/**
 * Entry file. Compiled to assets/js/main.min.js by `npm run build`.
 */
import { initMenu } from './menu.js';
import { initSliders } from './sliders.js';
import { initCaseStudies } from './case-studies.js';
import { initAnimations } from './animations.js';

initMenu();
initSliders();
initCaseStudies();
initAnimations();

// Tells the inline script in <head> that hidden content will be revealed.
window.purplerockReady = true;
