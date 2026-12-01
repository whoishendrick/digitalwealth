// const loader = document.getElementById("loader");
// const main = document.querySelector(".main")

// function init () {
//     setTimeout(()=>{
//         loader.style.opacity = 0;
//         loader.style.display = "none"

//         main.style.display = "block";
//         setTimeout(()=> main.style.opacity = 1, 50)
//         main.style.opacity = 1;
//     }, 3000)
// }

// init();

// $(window).on('load', function() {
// 	/*------------------
// 		Preloder
// 	--------------------*/
// 	$(".loader").fadeOut(); 
// 	$("#preloder").delay(400).fadeOut("slow");
// });

/* ---------------------------------------
 PRELOADER
 ----------------------------------------- */
$(window).on("load", function() {
	if ($("#preloader")[0]) {
		$("#preloader").delay(700).fadeTo(700, 0, function() {
			$(this).remove();
		});
	}
});

// // Counter Up 
// $(".counter").countUp({
//     delay: 10,
//     time: 1000
// });