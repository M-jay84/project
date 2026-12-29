# Project

A PHP website built with a lightweight controller and method-file structure.

## Structure

- `public/` is the web document root.
- `App/Controllers/` contains URL controllers.
- `App/Methods/` contains one PHP file per controller action.
- `App/Views/` contains page templates and layouts.
- `App/Helpers/functions.php` contains shared helper functions.
- `App/Libs/` contains shared application classes.

## URL pattern

`/controller/method/parameter`

A controller method loads its matching file from `App/Methods`. That method file can load data and call `view()` to render a template.

## Configuration

Update the development database settings and URL in `App/init.php` for your local environment. Do not commit production credentials.
