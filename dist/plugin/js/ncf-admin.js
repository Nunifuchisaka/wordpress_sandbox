/*
 * ATTENTION: The "eval" devtool has been used (maybe by default in mode: "development").
 * This devtool is neither made for production nor for readable output files.
 * It uses "eval()" calls to create a separate source file in the browser devtools.
 * If you are trying to read the output file, select a different devtool (https://webpack.js.org/configuration/devtool/)
 * or disable the default devtool with "devtool: false".
 * If you are looking for production-ready output files, see mode: "production" (https://webpack.js.org/configuration/mode/).
 */
/******/ (() => { // webpackBootstrap
/******/ 	var __webpack_modules__ = ({

/***/ "./src/plugin/js/ncf-admin.js"
/*!************************************!*\
  !*** ./src/plugin/js/ncf-admin.js ***!
  \************************************/
() {

eval("{jQuery(document).ready(function($) {\n  \n  // 行追加ボタンのクリックイベント\n  $(document).on('click', '.ncf-add-row', function() {\n    const wrapper = $(this).closest('.ncf-repeater-wrapper');\n    const template = wrapper.find('.ncf-repeater-template').html();\n    const index = new Date().getTime(); \n    const newRow = template.replace(/{index}/g, index);\n    $(this).before(newRow);\n  });\n\n  // 削除ボタンのクリックイベント\n  $(document).on('click', '.ncf-remove-row', function() {\n    if(confirm('削除しますか？')) {\n      $(this).closest('.ncf-repeater-row').remove();\n    }\n  });\n\n  // 【追加】コードコピー機能\n  $(document).on('click', '.ncf-copy-btn', function() {\n    // ボタンのすぐ上にあるテキストエリアを探す\n    const textarea = $(this).prev('.ncf-code-area');\n    \n    // テキストエリアを選択\n    textarea.select();\n    \n    // クリップボードにコピー\n    try {\n      document.execCommand('copy');\n      \n      // ボタンのテキストを一時的に変更してフィードバック\n      const originalText = $(this).text();\n      $(this).text('コピーしました！');\n      const btn = $(this);\n      setTimeout(function() {\n        btn.text(originalText);\n      }, 1500);\n      \n    } catch (err) {\n      alert('コピーに失敗しました');\n    }\n  });\n\n});\n\n//# sourceURL=webpack:///./src/plugin/js/ncf-admin.js?\n}");

/***/ }

/******/ 	});
/************************************************************************/
/******/ 	
/******/ 	// startup
/******/ 	// Load entry module and return exports
/******/ 	// This entry module can't be inlined because the eval devtool is used.
/******/ 	var __webpack_exports__ = {};
/******/ 	__webpack_modules__["./src/plugin/js/ncf-admin.js"]();
/******/ 	
/******/ })()
;