$(document).ready(function(){

	//show loading bar

	function showLoader(){

		$('.search-background').fadeIn(200);

	}

	//hide loading bar

	function hideLoader(){

		$('#sub_cont').fadeIn(1500);

		$('.search-background').fadeOut(200);

	};

	

	$('#search').keyup(function(e) {

  

      if(e.keyCode == 13) {

  

      	showLoader();

		$('#sub_cont').fadeIn(1500);

		$("#content #sub_cont").load("search.php?val=" + $("#search").val(), hideLoader());



      }

  

      });

	  

	$(".searchBtn").click(function(){

	

		//show the loading bar

		showLoader();

		$('#sub_cont').fadeIn(1500);

		  

		$("#content #sub_cont").load("search.php?val=" + $("#search").val(), hideLoader());



	});

});