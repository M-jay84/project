'use strict';
document.addEventListener('DOMContentLoaded', function () {
 document.querySelectorAll('.nav-toggle').forEach(function(button){
  button.addEventListener('click',function(){var nav=document.getElementById(button.getAttribute('aria-controls'));if(!nav)return;var expanded=button.getAttribute('aria-expanded')==='true';button.setAttribute('aria-expanded',expanded?'false':'true');nav.classList.toggle('is-open',!expanded);});
 });
});
