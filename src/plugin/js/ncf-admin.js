jQuery(document).ready(function($) {
  
  // 行追加ボタンのクリックイベント
  $(document).on('click', '.ncf-add-row', function() {
    const wrapper = $(this).closest('.ncf-repeater-wrapper');
    const template = wrapper.find('.ncf-repeater-template').html();
    const index = new Date().getTime(); 
    const newRow = template.replace(/{index}/g, index);
    $(this).before(newRow);
  });

  // 削除ボタンのクリックイベント
  $(document).on('click', '.ncf-remove-row', function() {
    if(confirm('削除しますか？')) {
      $(this).closest('.ncf-repeater-row').remove();
    }
  });

  // 【追加】コードコピー機能
  $(document).on('click', '.ncf-copy-btn', function() {
    // ボタンのすぐ上にあるテキストエリアを探す
    const textarea = $(this).prev('.ncf-code-area');
    
    // テキストエリアを選択
    textarea.select();
    
    // クリップボードにコピー
    try {
      document.execCommand('copy');
      
      // ボタンのテキストを一時的に変更してフィードバック
      const originalText = $(this).text();
      $(this).text('コピーしました！');
      const btn = $(this);
      setTimeout(function() {
        btn.text(originalText);
      }, 1500);
      
    } catch (err) {
      alert('コピーに失敗しました');
    }
  });

});