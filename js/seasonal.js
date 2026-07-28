// 季節表示切り替え
$(function() {
	var now = new Date();
	var month = now.getMonth() + 1;
	var day = now.getDate();
	var today = month * 100 + day;

	// かにふぐ：11/15〜3/31
	if (today >= 1115 || today <= 331) {
		$('.notice-kani').show();
	}
	// はも：4/20〜10/15
	if (today >= 420 && today <= 1015) {
		$('.notice-hamo').show();
	}
	// 松茸：9/01〜10/15
	if (today >= 901 && today <= 1015) {
		$('.bnr--matsutake').show();
	}
});