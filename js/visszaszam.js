window.onload = function() {
/*	set your parameters(
number to countdown from, 
pause between counts in milliseconds, 
function to execute when finished
) 
*/
startCountDown(5, 1000, myFunction);
}

function startCountDown(i, p, f) {
//	store parameters
var pause = p;
var fn = f;
//	make reference to div
var countDownObj = document.getElementById("countDown");
if (countDownObj == null) {
//	error
//alert("Átmeneti üzemzavar! Semmi pánik!");
//	bail
return;
}
countDownObj.count = function(i) {
//	write out count
countDownObj.innerHTML = i;
if (i == 0) {
//	execute function
fn();
//	stop
return;
}
setTimeout(function() {
//	repeat
countDownObj.count(i - 1);
},
pause
);
}
//	set it going
countDownObj.count(i);
}

function myFunction() {
alert("Na ezt nem lenne szabad látnod.");
}