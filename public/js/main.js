import { initNavigation, initMobileNavDropdown } from "./nav.js";
import fileUpload from "./fileUpload.js";

document.addEventListener("DOMContentLoaded", () => {
  initNavigation();
  initMobileNavDropdown();
  fileUpload();
});
