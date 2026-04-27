/******/ (() => { // webpackBootstrap
/******/ 	"use strict";
/******/ 	var __webpack_modules__ = ({

/***/ "./resources/js/modules/form.js":
/*!**************************************!*\
  !*** ./resources/js/modules/form.js ***!
  \**************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function _classCallCheck(instance, Constructor) { if (!(instance instanceof Constructor)) { throw new TypeError("Cannot call a class as a function"); } }
function _defineProperties(target, props) { for (var i = 0; i < props.length; i++) { var descriptor = props[i]; descriptor.enumerable = descriptor.enumerable || false; descriptor.configurable = true; if ("value" in descriptor) descriptor.writable = true; Object.defineProperty(target, _toPropertyKey(descriptor.key), descriptor); } }
function _createClass(Constructor, protoProps, staticProps) { if (protoProps) _defineProperties(Constructor.prototype, protoProps); if (staticProps) _defineProperties(Constructor, staticProps); Object.defineProperty(Constructor, "prototype", { writable: false }); return Constructor; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : String(i); }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }
var Form = /*#__PURE__*/function () {
  function Form() {
    _classCallCheck(this, Form);
  }
  _createClass(Form, null, [{
    key: "error",
    value: function error(field, isError) {
      var error = field.parentNode.querySelector('.field__error-icon');
      error.style.opacity = 0;
      if (isError) {
        setTimeout(function () {
          return error.style.opacity = 1;
        }, 150);
        error.classList.add('field__error-icon--active');
      } else {
        error.classList.remove('field__error-icon--active');
      }
    }
  }, {
    key: "action",
    value: function action(e) {
      var errors = e.target.querySelectorAll('.field__error-icon');
      var isError = Array.from(errors).some(function (item) {
        return item.classList.contains('field__error-icon--active');
      });
      isError && e.preventDefault();
    }
  }]);
  return Form;
}();
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (Form);

/***/ }),

/***/ "./resources/js/modules/validates.js":
/*!*******************************************!*\
  !*** ./resources/js/modules/validates.js ***!
  \*******************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

__webpack_require__.r(__webpack_exports__);
/* harmony export */ __webpack_require__.d(__webpack_exports__, {
/* harmony export */   "default": () => (__WEBPACK_DEFAULT_EXPORT__)
/* harmony export */ });
/* harmony import */ var _form__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./form */ "./resources/js/modules/form.js");
function _typeof(o) { "@babel/helpers - typeof"; return _typeof = "function" == typeof Symbol && "symbol" == typeof Symbol.iterator ? function (o) { return typeof o; } : function (o) { return o && "function" == typeof Symbol && o.constructor === Symbol && o !== Symbol.prototype ? "symbol" : typeof o; }, _typeof(o); }
function _classCallCheck(instance, Constructor) { if (!(instance instanceof Constructor)) { throw new TypeError("Cannot call a class as a function"); } }
function _defineProperties(target, props) { for (var i = 0; i < props.length; i++) { var descriptor = props[i]; descriptor.enumerable = descriptor.enumerable || false; descriptor.configurable = true; if ("value" in descriptor) descriptor.writable = true; Object.defineProperty(target, _toPropertyKey(descriptor.key), descriptor); } }
function _createClass(Constructor, protoProps, staticProps) { if (protoProps) _defineProperties(Constructor.prototype, protoProps); if (staticProps) _defineProperties(Constructor, staticProps); Object.defineProperty(Constructor, "prototype", { writable: false }); return Constructor; }
function _toPropertyKey(t) { var i = _toPrimitive(t, "string"); return "symbol" == _typeof(i) ? i : String(i); }
function _toPrimitive(t, r) { if ("object" != _typeof(t) || !t) return t; var e = t[Symbol.toPrimitive]; if (void 0 !== e) { var i = e.call(t, r || "default"); if ("object" != _typeof(i)) return i; throw new TypeError("@@toPrimitive must return a primitive value."); } return ("string" === r ? String : Number)(t); }

var Validates = /*#__PURE__*/function () {
  function Validates() {
    _classCallCheck(this, Validates);
  }
  _createClass(Validates, null, [{
    key: "empty",
    value: function empty(field) {
      !field.value.trim().length ? _form__WEBPACK_IMPORTED_MODULE_0__["default"].error(field, true) : _form__WEBPACK_IMPORTED_MODULE_0__["default"].error(field, false);
    }
  }, {
    key: "email",
    value: function email(field) {
      var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      !emailRegex.test(field.value) ? _form__WEBPACK_IMPORTED_MODULE_0__["default"].error(field, true) : _form__WEBPACK_IMPORTED_MODULE_0__["default"].error(field, false);
    }
  }, {
    key: "length",
    value: function length(field, min, max) {
      var value = field.value.trim().length;
      value < min || value > max ? _form__WEBPACK_IMPORTED_MODULE_0__["default"].error(field, true) : _form__WEBPACK_IMPORTED_MODULE_0__["default"].error(field, false);
    }
  }, {
    key: "verification",
    value: function verification(field_1, field_2) {
      field_1.value !== field_2.value ? _form__WEBPACK_IMPORTED_MODULE_0__["default"].error(field_2, true) : _form__WEBPACK_IMPORTED_MODULE_0__["default"].error(field_2, false);
    }
  }]);
  return Validates;
}();
/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (Validates);

/***/ })

/******/ 	});
/************************************************************************/
/******/ 	// The module cache
/******/ 	var __webpack_module_cache__ = {};
/******/ 	
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/ 		// Check if module is in cache
/******/ 		var cachedModule = __webpack_module_cache__[moduleId];
/******/ 		if (cachedModule !== undefined) {
/******/ 			return cachedModule.exports;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = __webpack_module_cache__[moduleId] = {
/******/ 			// no module.id needed
/******/ 			// no module.loaded needed
/******/ 			exports: {}
/******/ 		};
/******/ 	
/******/ 		// Execute the module function
/******/ 		__webpack_modules__[moduleId](module, module.exports, __webpack_require__);
/******/ 	
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/ 	
/************************************************************************/
/******/ 	/* webpack/runtime/define property getters */
/******/ 	(() => {
/******/ 		// define getter functions for harmony exports
/******/ 		__webpack_require__.d = (exports, definition) => {
/******/ 			for(var key in definition) {
/******/ 				if(__webpack_require__.o(definition, key) && !__webpack_require__.o(exports, key)) {
/******/ 					Object.defineProperty(exports, key, { enumerable: true, get: definition[key] });
/******/ 				}
/******/ 			}
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/hasOwnProperty shorthand */
/******/ 	(() => {
/******/ 		__webpack_require__.o = (obj, prop) => (Object.prototype.hasOwnProperty.call(obj, prop))
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/make namespace object */
/******/ 	(() => {
/******/ 		// define __esModule on exports
/******/ 		__webpack_require__.r = (exports) => {
/******/ 			if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 				Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 			}
/******/ 			Object.defineProperty(exports, '__esModule', { value: true });
/******/ 		};
/******/ 	})();
/******/ 	
/************************************************************************/
var __webpack_exports__ = {};
// This entry need to be wrapped in an IIFE because it need to be isolated against other modules in the chunk.
(() => {
/*!*************************************************!*\
  !*** ./resources/js/pages/auth/registration.js ***!
  \*************************************************/
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _modules_validates__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./../../modules/validates */ "./resources/js/modules/validates.js");
/* harmony import */ var _modules_form__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ../../modules/form */ "./resources/js/modules/form.js");


var form = document.querySelector('.auth__form'),
  fieldEmail = document.getElementById('email'),
  fieldName = document.getElementById('name'),
  fieldPassword = document.getElementById('password'),
  fieldVerificationPassword = document.getElementById('verification-password');
form.addEventListener('submit', function (e) {
  _modules_validates__WEBPACK_IMPORTED_MODULE_0__["default"].email(fieldEmail);
  _modules_validates__WEBPACK_IMPORTED_MODULE_0__["default"].length(fieldName, 1, 50);
  _modules_validates__WEBPACK_IMPORTED_MODULE_0__["default"].length(fieldPassword, 8, 32);
  _modules_validates__WEBPACK_IMPORTED_MODULE_0__["default"].verification(fieldPassword, fieldVerificationPassword);
  _modules_form__WEBPACK_IMPORTED_MODULE_1__["default"].action(e);
});
})();

/******/ })()
;