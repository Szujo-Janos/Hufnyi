/////villogoszöveg

$(function(){ 
 window.setInterval(function(){
   // 'blink' class is toggled into 'P' tag between the interval of 500 ms
   $('p').toggleClass('blink');
 }, 500);
});






//////////////
        var settimmer = 0;
        $(function(){
                window.setInterval(function() {
                    var timeCounter = $("b[id=show-time]").html();
                    var updateTime = eval(timeCounter)- eval(1);
                    $("b[id=show-time]").html(updateTime);
                }, 1000);

        });