/******/ (() => { // webpackBootstrap
var __webpack_exports__ = {};
/*!**********************************************!*\
  !*** ./resources/js/pages/panel/settings.js ***!
  \**********************************************/
var avatarUpload = document.getElementById('avatar-file'),
  avatarImg = document.getElementById('avatar-img');
avatarUpload.addEventListener('change', function (e) {
  var file = e.target.files[0];
  var url = URL.createObjectURL(file);
  avatarImg.src = url;
});
/******/ })()
;