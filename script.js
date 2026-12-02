/* ---------------------------------------
 PRELOADER
 ----------------------------------------- */
 $(window).on("load", function() {
	if ($("#preloader")[0]) {
		$("#preloader").delay(500).fadeTo(500, 0, function() {
			$(this).remove();
		});
	}
});

/*------------------
	Sticky nav
--------------------*/
$('main').waypoint(function(direction) {
    if(direction == 'down') {
        $('.navi').addClass('sticky');
    } else {
        $('.navi').removeClass('sticky');
    }
}, {
    offset: "20px"
});

/*------------------
	Background set
--------------------*/
$('.set-bg').each(function(){
    var bg = $(this).data('setbg');
    $(this).css('background-image', 'url('+ bg + ')');
});

/*------------------
	Testimonials
--------------------*/
$("#testimonial-slider").owlCarousel({
    items:1,
    navigation:false,
    pagination:true,
    autoplay:true,
    navText: ['<i class="ti-angle-left"><i>', '<i class="ti-angle-right"><i>'],
    margin: 20,
    nav: true,
    dots: false,
    loop: true,
});

/* ---------------------------------------------------
  BACK TO TOP
------------------------------------------------------ */
		
$(window).scroll(function() {
    if ($(this).scrollTop() > 800) {
        $("#back-to-top").addClass("show-back-to-top");
     } else {
        $("#back-to-top").removeClass("show-back-to-top");
    }
});
$("#back-to-top").on("click", function() {
    $("html, body").animate({
        scrollTop: 0
    }, 800);
    return false;
});

/* ---------------------------------------------------
  Tabs Deposit and Withdrawal
------------------------------------------------------ */

var tabButtons = document.querySelectorAll(".tab-container .button-container button");
var tabPanels = document.querySelectorAll(".tab-container .tabPanel");

function showPanel (panelIndex, colorCode){
    tabButtons.forEach(function(current){
        current.style.backgroundColor = colorCode;
        current.style.color = '#333';
    });
    tabButtons[panelIndex].style.backgroundColor = "#72147e";
    tabButtons[panelIndex].style.color = '#fff';

    tabPanels.forEach(function(current){
        current.style.display = "none";
    });
    tabPanels[panelIndex].style.display = "block";
    tabPanels[panelIndex].style.backgroundColor = colorCode;
};
showPanel(0, '#fff');

/*------------------
	CounterUp
--------------------*/

