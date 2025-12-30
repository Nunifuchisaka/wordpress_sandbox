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

eval("{jQuery(document).ready(function($) {\n  \n  // ------------------------------------\n  // リピーター機能\n  // ------------------------------------\n  $(document).on('click', '.ncf-add-row', function() {\n    const wrapper = $(this).closest('.ncf-repeater-wrapper');\n    const template = wrapper.find('.ncf-repeater-template').html();\n    const index = new Date().getTime(); \n    const newRow = template.replace(/{index}/g, index);\n    $(this).before(newRow);\n  });\n\n  $(document).on('click', '.ncf-remove-row', function() {\n    if(confirm('削除しますか？')) {\n      $(this).closest('.ncf-repeater-row').remove();\n    }\n  });\n\n  // ------------------------------------\n  // コードコピー機能\n  // ------------------------------------\n  $(document).on('click', '.ncf-copy-btn', function() {\n    const textarea = $(this).prev('.ncf-code-area');\n    textarea.select();\n    try {\n      document.execCommand('copy');\n      const originalText = $(this).text();\n      $(this).text('コピーしました！');\n      const btn = $(this);\n      setTimeout(function() {\n        btn.text(originalText);\n      }, 1500);\n    } catch (err) {\n      alert('コピーに失敗しました');\n    }\n  });\n\n  // ------------------------------------\n  // 画像アップロード機能\n  // ------------------------------------\n  let file_frame;\n\n  $(document).on('click', '.ncf-select-image', function(e) {\n    e.preventDefault();\n\n    const btn = $(this);\n    const container = btn.closest('.ncf-image-wrapper');\n    const inputId = container.find('.ncf-image-id');\n    const preview = container.find('.ncf-image-preview');\n    const removeBtn = container.find('.ncf-remove-image');\n\n    // すでにフレームが開いていればそれを開く（再利用はせず毎回作成するほうが安全）\n    // if ( file_frame ) { ... } の処理は複数フィールド対応のため省略し、毎回新規作成する\n\n    file_frame = wp.media({\n      title: '画像を選択',\n      button: { text: '画像を決定' },\n      multiple: false\n    });\n\n    // 画像選択時の処理\n    file_frame.on('select', function() {\n      const attachment = file_frame.state().get('selection').first().toJSON();\n      \n      // IDを隠しフィールドにセット\n      inputId.val(attachment.id);\n      \n      // プレビュー表示\n      let thumbUrl = attachment.url;\n      if ( attachment.sizes && attachment.sizes.thumbnail ) {\n        thumbUrl = attachment.sizes.thumbnail.url;\n      }\n      preview.attr('src', thumbUrl).removeClass('hidden');\n      \n      // ボタン表示切り替え\n      btn.text('画像を変更');\n      removeBtn.removeClass('hidden');\n    });\n\n    file_frame.open();\n  });\n\n  // 画像削除ボタン\n  $(document).on('click', '.ncf-remove-image', function(e) {\n    e.preventDefault();\n    const container = $(this).closest('.ncf-image-wrapper');\n    \n    // 値をクリア\n    container.find('.ncf-image-id').val('');\n    container.find('.ncf-image-preview').attr('src', '').addClass('hidden');\n    container.find('.ncf-select-image').text('画像を選択');\n    $(this).addClass('hidden');\n  });\n\n});\n\n//# sourceURL=webpack:///./src/plugin/js/ncf-admin.js?\n}");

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