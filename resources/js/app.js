import "./bootstrap";

import $ from "jquery";
window.$ = $;
window.jQuery = $;

import "preline";
import "preline/preline";
import { createIcons, icons } from "lucide";

document.addEventListener("DOMContentLoaded", () => {
    window.HSOverlay.autoInit();
    window.HSDropdown?.autoInit();
    window.HSAccordion?.autoInit();
    window.HSStaticMethods?.autoInit();
    window.HSRemoveElement?.autoInit();

    createIcons({ icons });
});

import "./main";
