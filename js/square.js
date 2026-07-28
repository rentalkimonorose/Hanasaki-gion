function myEnter(){
	myPassWord=prompt("パスワードを入力してください","");
	if ( myPassWord == "ohanadai" ){
		location.href="https://gion-hanasaki.square.site";
	} else {
		alert( "パスワードが違います" );
	}
}
// $(function() {
// 	$("#payment h2").on("click", function() {
// 		$(this).next().slideToggle("slow");
// 		$(this).toggleClass("active");
// 		return false
// 	})
// });