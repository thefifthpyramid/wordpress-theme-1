(function ($) {
    "use strict";

    // Spinner
    var spinner = function () {
        setTimeout(function () {
            if ($('#spinner').length > 0) {
                $('#spinner').removeClass('show');
            }
        }, 1);
    };
    spinner(0);
    
    
    // Initiate the wowjs
    new WOW().init();


    // Sticky Navbar
    $(window).scroll(function () {
        if ($(this).scrollTop() > 45) {
            $('.nav-bar').addClass('sticky-top shadow-sm');
        } else {
            $('.nav-bar').removeClass('sticky-top shadow-sm');
        }
    });


    // Hero Header carousel
    // $(".header-carousel").owlCarousel({
    //     items: 1,
    //     autoplay: true,
    //     smartSpeed: 2000,
    //     center: false,
    //     dots: false,
    //     loop: true,
    //     margin: 0,
    //     nav : true,
    //     navText : [
    //         '<i class="bi bi-arrow-left"></i>',
    //         '<i class="bi bi-arrow-right"></i>'
    //     ]
    // });


    // ProductList carousel
    // $(".productList-carousel").owlCarousel({
    //     autoplay: true,
    //     smartSpeed: 2000,
    //     dots: false,
    //     loop: true,
    //     margin: 25,
    //     nav : true,
    //     navText : [
    //         '<i class="fas fa-chevron-left"></i>',
    //         '<i class="fas fa-chevron-right"></i>'
    //     ],
    //     responsiveClass: true,
    //     responsive: {
    //         0:{
    //             items:1
    //         },
    //         576:{
    //             items:1
    //         },
    //         768:{
    //             items:2
    //         },
    //         992:{
    //             items:2
    //         },
    //         1200:{
    //             items:3
    //         }
    //     }
    // });

    // ProductList categories carousel
    // $(".productImg-carousel").owlCarousel({
    //     autoplay: true,
    //     smartSpeed: 1500,
    //     dots: false,
    //     loop: true,
    //     items: 1,
    //     margin: 25,
    //     nav : true,
    //     navText : [
    //         '<i class="bi bi-arrow-left"></i>',
    //         '<i class="bi bi-arrow-right"></i>'
    //     ]
    // });


    // Single Products carousel
    // $(".single-carousel").owlCarousel({
    //     autoplay: true,
    //     smartSpeed: 1500,
    //     dots: true,
    //     dotsData: true,
    //     loop: true,
    //     items: 1,
    //     nav : true,
    //     navText : [
    //         '<i class="bi bi-arrow-left"></i>',
    //         '<i class="bi bi-arrow-right"></i>'
    //     ]
    // });


    // ProductList carousel
    // $(".related-carousel").owlCarousel({
    //     autoplay: true,
    //     smartSpeed: 1500,
    //     dots: false,
    //     loop: true,
    //     margin: 25,
    //     nav : true,
    //     navText : [
    //         '<i class="fas fa-chevron-left"></i>',
    //         '<i class="fas fa-chevron-right"></i>'
    //     ],
    //     responsiveClass: true,
    //     responsive: {
    //         0:{
    //             items:1
    //         },
    //         576:{
    //             items:1
    //         },
    //         768:{
    //             items:2
    //         },
    //         992:{
    //             items:3
    //         },
    //         1200:{
    //             items:4
    //         }
    //     }
    // });



    // Product Quantity
    $('.quantity button').on('click', function () {
        var button = $(this);
        var oldValue = button.parent().parent().find('input').val();
        if (button.hasClass('btn-plus')) {
            var newVal = parseFloat(oldValue) + 1;
        } else {
            if (oldValue > 0) {
                var newVal = parseFloat(oldValue) - 1;
            } else {
                newVal = 0;
            }
        }
        button.parent().parent().find('input').val(newVal);
    });


    
   // Back to top button
   $(window).scroll(function () {
    if ($(this).scrollTop() > 300) {
        $('.back-to-top').fadeIn('slow');
    } else {
        $('.back-to-top').fadeOut('slow');
    }
    });
    $('.back-to-top').click(function () {
        $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
        return false;
    });




    //Ajax - cart function
    // function updateCartLink() {
    //     $.ajax({
    //         url: wc_add_to_cart_params.ajax_url,
    //         type: 'POST',
    //         data: { action: 'get_cart_link_subtotal' },
    //         success: function(response){
    //             $('a[href="<?php echo esc_url(wc_get_cart_url()); ?>"] span.text-dark').text(response.subtotal);
    //         }
    //     });
    // }


    
    // $(document.body).on('updated_cart_totals added_to_cart removed_from_cart', function(){
    //     updateCartLink();
    // });

    // // 
    // updateCartLink();

})(jQuery);



document.addEventListener("DOMContentLoaded", function() {
    const carousel = document.querySelector(".single-carousel");
    if (!carousel) return;

    const slides = Array.from(carousel.querySelectorAll(".single-inner"));

    // ضع الصور داخل wrapper جديد
    const wrapper = document.createElement("div");
    wrapper.className = "slides-wrapper";
    slides.forEach(slide => wrapper.appendChild(slide));
    carousel.appendChild(wrapper);

    let current = 0;

    // إنشاء الدوتس
    const dotsContainer = document.createElement("div");
    dotsContainer.className = "owl-dots";
    slides.forEach((slide, idx) => {
        const dot = document.createElement("div");
        dot.className = "owl-dot";
        const img = slide.querySelector("img").cloneNode();
        img.style.width = "100%";
        dot.appendChild(img);
        dot.addEventListener("click", () => {
            current = idx;
            updateCarousel();
        });
        dotsContainer.appendChild(dot);
    });
    carousel.parentElement.appendChild(dotsContainer);

    // أزرار Prev/Next
    const prevBtn = document.createElement("div");
    prevBtn.className = "owl-prev";
    prevBtn.innerHTML = "<i class='bi bi-arrow-left'></i>";
    prevBtn.addEventListener("click", () => {
        current = (current - 1 + slides.length) % slides.length;
        updateCarousel();
    });

    const nextBtn = document.createElement("div");
    nextBtn.className = "owl-next";
    nextBtn.innerHTML = "<i class='bi bi-arrow-right'></i>";
    nextBtn.addEventListener("click", () => {
        current = (current + 1) % slides.length;
        updateCarousel();
    });

    carousel.parentElement.appendChild(prevBtn);
    carousel.parentElement.appendChild(nextBtn);

    function updateCarousel() {
        const width = carousel.offsetWidth; // عرض العنصر الرئيسي
        wrapper.style.transform = `translateX(-${current * width}px)`;
        dotsContainer.querySelectorAll(".owl-dot").forEach((dot, idx) => {
            dot.classList.toggle("active", idx === current);
        });
    }

    window.addEventListener("resize", updateCarousel);
    updateCarousel();
});



jQuery(document).ready(function($){

    // - nad + btn
   $(document).off('click', '.qty-btn').on('click', '.qty-btn', function(e){
    e.preventDefault();
    e.stopPropagation();

    var action = $(this).data('action');
    var cart_item = $(this).data('cart-item');
    var input = $('.cart-qty-input[data-cart-item="'+cart_item+'"]');
    var qty = parseInt(input.val());

    if(action === 'plus') qty++;
    if(action === 'minus' && qty > 1) qty--;

    input.val(qty);

    $.ajax({
        url: wc_add_to_cart_params.ajax_url,
        type: 'POST',
        data: {
            action: 'update_cart_item_qty',
            cart_item_key: cart_item,
            quantity: qty
        },
        success: function(response){
            location.reload();
        }
    });
});


    // deleting btn
    $(document).off('click', '.remove-cart-item').on('click', '.remove-cart-item', function(e){
        e.preventDefault();

        var cart_item = $(this).data('cart-item');

        $.ajax({
            url: wc_add_to_cart_params.ajax_url,
            type: 'POST',
            data: {
                action: 'remove_cart_item',
                cart_item_key: cart_item
            },
            success: function(response){
                location.reload();
            }
        });
    });

});

