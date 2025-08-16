(function($){

    var totop = $('#back-top'),
        win = $(window);

    totop.on('click', function () {

        $("html,body").animate({
            scrollTop: 0
        }, 500);

    });

    win.on('scroll', function () {

        if (win.scrollTop() > 250) {
            totop.fadeIn();
        } else {
            totop.fadeOut();
        }

    });

    $(".meta-filters button").on("click", function(e){
        $(this).next(".drop-menu").toggleClass("show")
    })

    $(".lang-list li").each(function(){
        $(this).on("click", function(){
            var lang = $(this).text();
            $(".selected-lang").text(lang);
            $(".lang-list").removeClass("show")
        });
    });

    $(".currency-list li").each(function(){
        $(this).on("click", function(){
            var lang = $(this).text();
            $(".selected-currency").text(lang);
            $(".currency-list").removeClass("show")
        });
    });

    $(".four-column-slider").owlCarousel({
        items:4,
        dots:false,
        nav:true,
        navText : ["<i class='fa-solid fa-chevron-left'></i>","<i class='fa-solid fa-chevron-right'></i>"],
        margin:24,
        responsive:{
            0:{
                items:1,
                nav:false,
                dots:true
            },
            360:{
                items:2,
                nav:false,
                dots:true,
                margin:16
            },
            576:{
                items:2,
                nav:true
            },
            768:{
                items:3,
            },
            992:{
                items:4,
            }
        }
    })

    $(".three-column-slider").owlCarousel({
        items:3,
        dots:false,
        nav:true,
        navText : ["<i class='fa-solid fa-chevron-left'></i>","<i class='fa-solid fa-chevron-right'></i>"],
        margin:24,
        responsive:{
            0:{
                items:1,
                nav:false,
                dots:true,
            },
            360:{
                items:2,
                nav:false,
                dots:true,
                margin:16
            },
            576:{
                items:2,
                nav:true,
            },
            768:{
                items:3,
            }
        }
    })

    if(win.width () <= 991){

        $(".mobile-menu").on("click",function(e){
            $(".ecom-header-menu").addClass("show")
        })

        $(".close-icon").on("click",function(e){
            $(".ecom-header-menu").removeClass("show")
        })

        if($("li.menu-item-has-children").length){

            $("li.menu-item-has-children").on("click",function(e){
                e.preventDefault();
                if($(this).hasClass("open")){
                    $(this).removeClass("open")
                }else{
                    $(this).addClass("open")
                }
                $(this).children(".sub-menu").toggleClass("open");
            })
        }

    }

})(jQuery);


(function ($) {

    // Sticky Nav

    const headerContainer = $(".ecom-header");
    window.onscroll = ()=>{
        this.scrollY > 80 ? headerContainer.addClass("sticky") : headerContainer.removeClass("sticky");
    }

})(jQuery);
