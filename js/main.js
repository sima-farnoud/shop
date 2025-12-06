$('.m-slider').owlCarousel({
    loop:true,
    margin:0,
    nav:true,
    rtl: true,
    navText : "",
    responsive:{
        0:{
            items:1
        },
        600:{
            items:1
        },
        1000:{
            items:1
        }
    }
})
$('.product-slider').owlCarousel({
    loop:false,
    margin:0,
    nav:true,
    rtl: true,
    navText : "",
    responsive:{
        0:{
            items:1
        },
        600:{
            items:1
        },
        1000:{
            items:5
        }
    }
})
$('.amazing-slider').owlCarousel({
    loop:false,
    margin:0,
    nav:true,
    rtl: true,
    navText : "",
    responsive:{
        0:{
            items:1
        },
        600:{
            items:1
        },
        1000:{
            items:5
        }
    }
})

$('.brand-slider').owlCarousel({
    loop:true,
    margin:0,
    nav:true,
    rtl: true,
    navText : "",
    dots: false,
    responsive:{
        0:{
            items:1
        },
        600:{
            items:1
        },
        1000:{
            items:6
        }
    }
})
$('.related-slider').owlCarousel({
    loop:false,
    margin:0,
    nav:true,
    rtl: true,
    navText : "",
    responsive:{
        0:{
            items:1
        },
        600:{
            items:1
        },
        1000:{
            items:5
        }
    }
})


$(document).ready(function () {
    $('.floating-button i').click(function () {
        $('.contact-list').slideToggle();
        if ($(this).hasClass('fa-comment-dots')) {
            $(this).removeClass('fa-comment-dots').addClass('fa-multiply');
            $(this).css({
                'transform' : 'rotate(180deg)',
            })
        }
        else {
            $(this).removeClass('fa-multiply').addClass('fa-comment-dots');
            $(this).css({
                'transform' : 'rotate(0deg)',
            })
        }
    })
})


$("#scrollup").click(function () {
    $('html').animate({scrollTop:0}, 1000);
})


$(document).ready(function (){
    function countdownTimer() {
        var countdownElements = document.querySelectorAll('.box-timer');
        countdownElements.forEach(function (countdownElement) {
            var daysElements = countdownElement.querySelectorAll('.days-value');
            var hoursElements = countdownElement.querySelectorAll('.hours-value');
            var minutesElements = countdownElement.querySelectorAll('.minutes-value');
            var secondsElements = countdownElement.querySelectorAll('.seconds-value');
            var messageElement = countdownElement.querySelector('.timer-message');
            var messagesElement = countdownElement.querySelector('.massages-heddin');
            var targetYear = parseInt(countdownElement.dataset.targetYear);
            var targetMonth = parseInt(countdownElement.dataset.targetMonth) - 1;
            var targetDay = parseInt(countdownElement.dataset.targetDay);
            var targetHour = parseInt(countdownElement.dataset.targetHour);
            var targetMinute = parseInt(countdownElement.dataset.targetMinute);
            var targetSecond = parseInt(countdownElement.dataset.targetSecond);
            var targetDate = new Date(targetYear, targetMonth, targetDay, targetHour, targetMinute, targetSecond);

            function updateTimer() {
                var now = new Date().getTime();
                var timeRemaining = targetDate - now;
                var days = Math.floor(timeRemaining / (1000 * 60 * 60 * 24));
                var hours = Math.floor((timeRemaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                var minutes = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60));
                var seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000);
                for (var i = 0; i < daysElements.length; i++) {
                    daysElements[i].innerHTML = days;
                }
                for (var i = 0; i < hoursElements.length; i++) {
                    hoursElements[i].innerHTML = hours;
                }
                for (var i = 0; i < minutesElements.length; i++) {
                    minutesElements[i].innerHTML = minutes;
                }
                for (var i = 0; i < secondsElements.length; i++) {
                    secondsElements[i].innerHTML = seconds;
                }
                if (timeRemaining > 0) {
                    setTimeout(updateTimer, 1000);
                } else {
                    messagesElement.style.display = 'none';
                }
            }

            updateTimer();
        });
    }
    countdownTimer();
});



$(document).ready(function (){
    var modal_login = document.getElementById("modal_login");
// Get the button that opens the modal
    var btn_modal_login = document.getElementById("btn_modal_login");
// Get the <span> element that closes the modal
    var close_login = document.getElementsByClassName("close_login")[0];
// When the user clicks the button, open the modal
    btn_modal_login.onclick = function() {
        modal_login.style.display = "block";
    }
// When the user clicks on <span> (x), close the modal
    close_login.onclick = function() {
        modal_login.style.display = "none";
    }
    window.onclick = function(event) {
        if (event.target == modal_login) {
            modal_login.style.display = "none";
        }
    }

})


$('.message a').click(function(){
    $('.form-login-web form').animate({height: "toggle", opacity: "toggle"}, "slow");
});

$(document).on( 'click', 'button.plus, button.minus', function() {
    var qty = $( this ).parent( '.quantity' ).find( '.qty' );
    var val = parseFloat(qty.val());
    var max = parseFloat(qty.attr( 'max' ));
    var min = parseFloat(qty.attr( 'min' ));
    var step = parseFloat(qty.attr( 'step' ));
    if ( $( this ).is( '.plus' ) ) {
        if ( max && ( max <= val ) ) {
            qty.val( max ).change();
        } else {
            qty.val( val + step ).change();
        }
    } else {
        if ( min && ( min >= val ) ) {
            qty.val( min ).change();
        } else if ( val > 1 ) {
            qty.val( val - step ).change();
        }
    }
});

$(".addtocart_button a.product_type_simple").click(function () {
    $(this).css({
        'transform':'rotate(1080deg)',
    })
    $('#modal_add_to_cart').delay(1000).fadeIn();
    $('#modal_add_to_cart').delay(1000).fadeOut();
})

$(document).ready(function () {
    $('.search-main').click(function () {
        $('.overlay').addClass('show');
    })
})
$(document).click(function (e) {
    $('.content-ajax-search').removeClass('show');
    $('.loader-ajax-search').removeClass('show');

    if (!$(e.target).closest('.search-main').length) {
        $('.overlay').removeClass('show');
    }
});






