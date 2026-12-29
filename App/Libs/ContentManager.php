<?php
declare(strict_types=1);
namespace App\Libs;

use InvalidArgumentException;
use PDO;

final class ContentManager
{
    private const TYPES = ['article','ancient_text','biography','mythology','philosophy','book','documentary','video','podcast','story','activity','puzzle','download'];

    public static function save(array $data, ?int $contentId, int $userId): int
    {
        $section = (string)($data['section'] ?? 'adult');
        $type = (string)($data['content_type'] ?? 'article');
        $title = trim((string)($data['title'] ?? ''));
        $summary = trim((string)($data['summary'] ?? ''));
        $body = (string)($data['body'] ?? '');

        if (!in_array($section, ['adult','kids'], true)) throw new InvalidArgumentException('Choose a valid website section.');
        if (!in_array($type, self::TYPES, true)) throw new InvalidArgumentException('Choose a valid content type.');
        if ($title === '' || mb_strlen($title) > 255) throw new InvalidArgumentException('A title is required (maximum 255 characters).');
        if (mb_strlen($summary) > 5000 || mb_strlen($body) > 2000000) throw new InvalidArgumentException('The content is too long.');

        $slug = self::uniqueSlug((string)($data['slug'] ?? ''), $title, $section, $contentId);
        $seoTitle = trim((string)($data['seo_title'] ?? ''));
        $seoDescription = trim((string)($data['seo_description'] ?? ''));
        $canonical = trim((string)($data['canonical_url'] ?? ''));
        $mediaId = filter_var($data['featured_media_id'] ?? null, FILTER_VALIDATE_INT);
        $mediaId = $mediaId !== false && $mediaId > 0 ? $mediaId : null;
        if ($canonical !== '' && (!filter_var($canonical, FILTER_VALIDATE_URL) || !in_array(strtolower((string)parse_url($canonical, PHP_URL_SCHEME)), ['http', 'https'], true))) {
            throw new InvalidArgumentException('Canonical URL must be a valid HTTP or HTTPS address.');
        }
        if ($mediaId !== null && DB::fetch('SELECT id FROM media WHERE id = ? AND section = ? AND media_type = "image"', [$mediaId, $section]) === null) {
            throw new InvalidArgumentException('Choose an image from the same website section as this content.');
        }

        return DB::transaction(function (PDO $pdo) use ($data,$contentId,$userId,$section,$type,$title,$summary,$body,$slug,$seoTitle,$seoDescription,$canonical,$mediaId): int {
            if ($contentId !== null) {
                $q = $pdo->prepare('SELECT id FROM content_items WHERE id = ? FOR UPDATE');
                $q->execute([$contentId]);
                if (!$q->fetchColumn()) throw new InvalidArgumentException('The content record could not be found.');
                $q = $pdo->prepare('INSERT INTO content_revisions (content_id, editor_id, title, summary, body, revision_note) SELECT id, ?, title, summary, body, ? FROM content_items WHERE id = ?');
                $q->execute([$userId, 'Saved before edit', $contentId]);
                $q = $pdo->prepare("UPDATE content_items SET section=?, content_type=?, title=?, slug=?, summary=?, body=?, seo_title=?, seo_description=?, canonical_url=?, featured_media_id=?, status='draft', reviewer_id=NULL, scheduled_at=NULL WHERE id=?");
                $q->execute([$section,$type,$title,$slug,$summary,$body,$seoTitle ?: null,$seoDescription ?: null,$canonical ?: null,$mediaId,$contentId]);
                $id = $contentId;
            } else {
                $q = $pdo->prepare("INSERT INTO content_items (section,content_type,status,title,slug,summary,body,seo_title,seo_description,canonical_url,author_id,featured_media_id) VALUES (?,?,'draft',?,?,?,?,?,?,?,?,?)");
                $q->execute([$section,$type,$title,$slug,$summary,$body,$seoTitle ?: null,$seoDescription ?: null,$canonical ?: null,$userId,$mediaId]);
                $id = (int)$pdo->lastInsertId();
            }

            $q = $pdo->prepare('INSERT INTO content_revisions (content_id,editor_id,title,summary,body,revision_note) VALUES (?,?,?,?,?,?)');
            $q->execute([$id,$userId,$title,$summary,$body,$contentId === null ? 'Initial draft' : 'Saved draft']);
            self::syncRelations($pdo,$id,$section,$data);
            self::syncSources($pdo,$id,$data);
            self::syncRights($pdo,$id,$data);
            return $id;
        });
    }

    public static function changeStatus(int $id, string $action, int $userId, ?string $scheduledAt = null): void
    {
        $row = DB::fetch('SELECT id,status FROM content_items WHERE id=?', [$id]);
        if ($row === null) throw new InvalidArgumentException('Content record not found.');
        switch ($action) {
            case 'submit':
                if (!in_array($row['status'], ['draft','in_review'], true)) throw new InvalidArgumentException('Only drafts can be submitted for review.');
                DB::run("UPDATE content_items SET status='in_review' WHERE id=?", [$id]);
                break;
            case 'approve':
                if ($row['status'] !== 'in_review') throw new InvalidArgumentException('Only content in review can be approved.');
                DB::run("UPDATE content_items SET status='approved', reviewer_id=? WHERE id=?", [$userId,$id]);
                break;
            case 'publish':
                if (!in_array($row['status'], ['approved','scheduled'], true)) throw new InvalidArgumentException('Content must be approved before publication.');
                DB::run("UPDATE content_items SET status='published', published_at=UTC_TIMESTAMP(), scheduled_at=NULL WHERE id=?", [$id]);
                break;
            case 'schedule':
                if ($row['status'] !== 'approved') throw new InvalidArgumentException('Only approved content can be scheduled.');
                $timezone = new \DateTimeZone((string)(getenv('APP_TIMEZONE') ?: 'UTC'));
                $date = \DateTimeImmutable::createFromFormat('Y-m-d\\TH:i', (string)$scheduledAt, $timezone);
                $errors = \DateTimeImmutable::getLastErrors();
                if (!$date || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0)) || $date <= new \DateTimeImmutable('now', $timezone)) {
                    throw new InvalidArgumentException('Choose a valid future publication date and time.');
                }
                $utcDate = $date->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d H:i:s');
                DB::run("UPDATE content_items SET status='scheduled', scheduled_at=? WHERE id=?", [$utcDate, $id]);
                break;
            case 'archive':
                DB::run("UPDATE content_items SET status='archived', scheduled_at=NULL WHERE id=?", [$id]);
                break;
            case 'restore':
                if ($row['status'] !== 'archived') throw new InvalidArgumentException('Only archived content can be restored.');
                DB::run("UPDATE content_items SET status='draft', published_at=NULL WHERE id=?", [$id]);
                break;
            default:
                throw new InvalidArgumentException('Unknown content action.');
        }
        AuditLog::write($userId, 'content.'.$action, 'content', $id);
    }

    public static function slugify(string $value): string
    {
        $value = mb_strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/u', '-', $value) ?? '';
        return trim($value, '-') ?: 'content';
    }

    private static function uniqueSlug(string $requested, string $title, string $section, ?int $ignoreId): string
    {
        $base = self::slugify($requested !== '' ? $requested : $title);
        $slug = $base;
        $n = 2;
        do {
            $sql = 'SELECT id FROM content_items WHERE section=? AND slug=?';
            $args = [$section,$slug];
            if ($ignoreId !== null) { $sql .= ' AND id<>?'; $args[] = $ignoreId; }
            if (DB::fetch($sql.' LIMIT 1',$args) === null) return $slug;
            $slug = $base.'-'.$n++;
        } while (true);
    }

    private static function syncRelations(PDO $pdo, int $id, string $section, array $data): void
    {
        foreach (['content_topics','content_categories','content_tags'] as $table) {
            $pdo->prepare('DELETE FROM '.$table.' WHERE content_id=?')->execute([$id]);
        }
        foreach (self::cleanIds($data['topic_ids'] ?? []) as $topicId) {
            $q=$pdo->prepare('SELECT id FROM topics WHERE id=?'); $q->execute([$topicId]);
            if ($q->fetchColumn()) $pdo->prepare('INSERT IGNORE INTO content_topics (content_id,topic_id) VALUES (?,?)')->execute([$id,$topicId]);
        }
        foreach (self::cleanIds($data['category_ids'] ?? []) as $categoryId) {
            $q=$pdo->prepare('SELECT id FROM categories WHERE id=? AND section=?'); $q->execute([$categoryId,$section]);
            if ($q->fetchColumn()) $pdo->prepare('INSERT IGNORE INTO content_categories (content_id,category_id) VALUES (?,?)')->execute([$id,$categoryId]);
        }
        $names = preg_split('/[,\\r\\n]+/', (string)($data['tag_names'] ?? ''), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        foreach (array_unique(array_map('trim',$names)) as $name) {
            if ($name === '' || mb_strlen($name)>100) continue;
            $slug=self::slugify($name);
            $q=$pdo->prepare('SELECT id FROM tags WHERE slug=?'); $q->execute([$slug]); $tagId=$q->fetchColumn();
            if (!$tagId) { $pdo->prepare('INSERT INTO tags (name,slug) VALUES (?,?)')->execute([$name,$slug]); $tagId=$pdo->lastInsertId(); }
            $pdo->prepare('INSERT IGNORE INTO content_tags (content_id,tag_id) VALUES (?,?)')->execute([$id,(int)$tagId]);
        }
    }

    private static function syncSources(PDO $pdo, int $id, array $data): void
    {
        $pdo->prepare('DELETE FROM content_sources WHERE content_id=?')->execute([$id]);
        $lines=preg_split('/\\r\\n|\\r|\\n/',trim((string)($data['sources'] ?? ''))) ?: [];
        $order=0;
        foreach ($lines as $line) {
            $parts=array_map('trim',explode('|',$line,2)); $title=$parts[0] ?? ''; $url=$parts[1] ?? '';
            if ($title==='') continue;
            if ($url!=='' && !filter_var($url,FILTER_VALIDATE_URL)) continue;
            $sourceId=null;
            if ($url!=='') { $q=$pdo->prepare('SELECT id FROM sources WHERE source_url=? LIMIT 1'); $q->execute([$url]); $sourceId=$q->fetchColumn(); }
            if (!$sourceId) { $pdo->prepare('INSERT INTO sources (title,source_url,accessed_at) VALUES (?,?,UTC_DATE())')->execute([$title,$url ?: null]); $sourceId=$pdo->lastInsertId(); }
            $pdo->prepare('INSERT INTO content_sources (content_id,source_id,sort_order) VALUES (?,?,?)')->execute([$id,(int)$sourceId,$order++]);
        }
    }

    private static function syncRights(PDO $pdo, int $id, array $data): void
    {
        $status=(string)($data['rights_status'] ?? 'unknown');
        if (!in_array($status,['public_domain','licensed','original','permission_pending','unknown'],true)) return;
        $q=$pdo->prepare('SELECT id FROM rights_records WHERE content_id=? AND media_id IS NULL ORDER BY id DESC LIMIT 1');
        $q->execute([$id]); $rightsId=$q->fetchColumn();
        $values=[$status,trim((string)($data['licence_name'] ?? '')) ?: null,trim((string)($data['rights_holder'] ?? '')) ?: null,trim((string)($data['attribution'] ?? '')) ?: null];
        if ($rightsId) {
            $pdo->prepare('UPDATE rights_records SET rights_status=?,licence_name=?,rights_holder=?,attribution=?,reviewed_at=UTC_TIMESTAMP() WHERE id=?')->execute([...$values,(int)$rightsId]);
        } else {
            $pdo->prepare('INSERT INTO rights_records (content_id,rights_status,licence_name,rights_holder,attribution,reviewed_at) VALUES (?,?,?,?,?,UTC_TIMESTAMP())')->execute([$id,...$values]);
        }
    }

    private static function cleanIds(mixed $value): array
    {
        if (!is_array($value)) return [];
        $ids=[];
        foreach ($value as $item) { $id=filter_var($item,FILTER_VALIDATE_INT); if ($id!==false && $id>0) $ids[]=(int)$id; }
        return array_values(array_unique($ids));
    }
}
