import './stimulus_bootstrap.js';

/*
 * Welcome to your app's main JavaScript file!
 *
 * This file will be included onto the page via the importmap() Twig function,
 * which should already be in your base.html.twig.
 */

/* **********
 * JS Import
 ********* */
import './slider.js';
import '../themes/gian/js/sidebar.js';
// import '../themes/gian/js/loader.js';

/* **********
 * CSS Import
 ********* */
import '../themes/gian/css/bootstrap-5.3.8.css';
import '../themes/gian/css/app.css';
import '../themes/gian/css/fonts.css';
// import '../themes/gian/css/loader.css';
import '../themes/gian/css/scrollbar.css';
import '../themes/gian/css/sidebar.css';
import '../themes/gian/css/title.css';

console.log('This log comes from assets/app.js - welcome to AssetMapper! 🎉');
