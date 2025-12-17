(function ($) {
  $(window).scroll(function () {
    if ($(this).scrollTop() > 150) {
      $('.navbar__top').addClass('navbar__top__shrink');
    } else {
      $('.navbar__top').removeClass('navbar__top__shrink');
    }
  })

  $('.hamburger__menu').on('click', function () {
    $('.menu').toggleClass('animate');
  })
  $(document).on("click", "#cust_btn", function () {
    $("#myModal").modal("toggle");
  })

  $('.slide__menu__open').on('click', function () {
    var menu = $(this).attr('data-menu');
    $(menu).toggleClass('slide__menu__expanded');
    $(menu).parent().toggleClass('slide__menu__expanded');
  });
  $('.slide__menu__wrapp, .slide__menu__close').on('click', function (event) {
    if ($(event.target).hasClass('slide__menu') || $(event.target).hasClass('slide__menu__close')) {
      $('.slide__menu__expanded').removeClass('slide__menu__expanded');
    }
  });


  $(document).ready(function () {
    $(".plus__btn").click(function () {
      var val = $(".number__quantity").val();
      val++;
      if (val >= 1) {
        $(".number__quantity").attr("value", val);
      }
    });
    $(".minus__btn").click(function () {
      var val = $(".number__quantity").val();
      val--;
      if (val >= 1) {
        $(".number__quantity").attr("value", val);
      }
    });
  });

  $('#slider__wrapp').slick({
    dots: false,
    arrows: true,
    infinite: true,
    slidesToShow: 4,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 5000,
    responsive: [
      {
        breakpoint: 1201,
        settings: {
          slidesToShow: 3,
        }
      },
      {
        breakpoint: 1025,
        settings: {
          slidesToShow: 3,
        }
      },
      {
        breakpoint: 991,
        settings: {
          slidesToShow: 2,
        }
      }
    ]
  });

  $('#collaboration__wrapp').slick({
    dots: false,
    arrows: true,
    infinite: true,
    slidesToShow: 6,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 5000,
    // responsive: [
    //   {
    //     breakpoint: 1201,
    //     settings: {
    //       slidesToShow: 1,
    //     }
    //   },
    //   {
    //     breakpoint: 1025,
    //     settings: {
    //       slidesToShow: 1,
    //     }
    //   },
    //   {
    //     breakpoint: 991,
    //     settings: {
    //       slidesToShow: 1,
    //     }
    //   }
    // ]
  });
$('#parents__testimonials__wrapp').slick({
    dots: false,
    arrows: false,
    infinite: false,
    slidesToShow: 3,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 5000,
    responsive: [
      {
        breakpoint: 1201,
        settings: {
          slidesToShow: 3,
        }
      },
      {
        breakpoint: 1025,
        settings: {
          slidesToShow: 3,
        }
      },
      {
        breakpoint: 768,
        settings: {
          slidesToShow: 1,
        }
      }
    ]
  });


  $('#blog__slider').slick({
		rows: 2,
		dots: true,
		arrows: false,
		infinite: true,
		speed: 300,
		slidesToShow: 1,
		slidesToScroll: 1
});

  $('.nav__tabs').slick({
		dots: false,
		arrows: true,
		infinite: false,
		speed: 300,
		slidesToShow: 5,
		slidesToScroll: 1
});


  var swiper = new Swiper('.swiper__container', {
  slidesPerView: 1,
  spaceBetween: 40,
  // loop: true,
  autoplay: {
  delay: 5000,
  },
  //  pagination: {
  //   el: '.swiper-pagination',
  //   clickable: true,
  // },
  navigation: {
    nextEl: '.next-btn',
    prevEl: '.prev-btn',
  },
  breakpoints: {
    640: {
      slidesPerView: 2,
      spaceBetween: 10,
    },
    768: {
      slidesPerView: 3,
      spaceBetween: 10,
    },
    1024: {
      slidesPerView: 3.2,
      spaceBetween: 40,
    },
  }
});


  function isScrolledIntoView(elem) {
    var docViewTop = $(window).scrollTop();
    var docViewBottom = docViewTop + $(window).height();
    var elemTop = $(elem).offset().top;
    var elemBottom = elemTop + $(elem).height();
    return ((elemBottom <= docViewBottom));
  }
  function countUp() {
    $('.counter').each(function () {
      var $this = $(this),
        countTo = $this.attr('data-count');
      ended = $this.attr('ended');

      if (ended != "true" && isScrolledIntoView($this)) {
        $({ countNum: $this.text() }).animate({
          countNum: countTo
        },
          {
            duration: 2500,
            easing: 'swing',
            step: function () {
              $this.text(Math.floor(this.countNum));
            },
            complete: function () {
              $this.text(this.countNum);
            }
          });
        $this.attr('ended', 'true');
      }
    });
  }
  if (isScrolledIntoView(".counter")) {
    countUp();
  }
  $(document).scroll(function () {
    if (isScrolledIntoView(".counter")) {
      countUp();
    }
  });


//   var gallerySlider = new Swiper('.gallery__slider', {
//     pagination: {
//        el: '.swiper-pagination',
//        type: 'bullets',
//        clickable: true
//     },
//     navigation: {
//        nextEl: '.swiper-button-next',
//        prevEl: '.swiper-button-prev',
//     },
// 		effect: 'coverflow',
// 		loop: true,
// 		centeredSlides: true,
// 		slidesPerView: 'auto',
//         initialSlide: 0,
//         autoplay: {
//             delay: 5000,
//             disableOnInteraction: true, // Stop autoplay if user interacts
//         },
// 		coverflowEffect: {
// 			rotate: 0,
// 			stretch: 100,
// 			depth: 150,
// 			modifier: 1.5,
// 			slideShadows: false,
// 		}
//     });
var gallerySlider = new Swiper('.gallery__slider', {
    pagination: {
      el: '.swiper-pagination',
      type: 'bullets',
      clickable: true
    },
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    effect: 'coverflow',
    loop: false,
    centeredSlides: true,
    slidesPerView: 'auto',
    initialSlide: 1,
    autoplay: true,
    coverflowEffect: {
      rotate: 0,
      stretch: 100,
      depth: 150,
      modifier: 1.5,
      slideShadows: false,
    },
  breakpoints: {
      640: {
        slidesPerView: 1,
        centeredSlides: true,
      },
      768: {
        slidesPerView: 1,
        centeredSlides: true,
      },
      1024: {
        slidesPerView:3,
        centeredSlides: true,
      },
    }
  });


// var swiper = new Swiper(".gallery__swiper", {
//   loop: false,
//   speed: 4000,
//   slidesPerView: 5,
//   spaceBetween: 24,
//   freeMode: true,
//   freeModeMomentum: false,
//   autoplay: {
//     delay: 0,
//     disableOnInteraction: false
//   }
// });
var swiper = new Swiper(".gallery__swiper", {
    loop: false,
    speed: 4000,
    slidesPerView: 5,
    spaceBetween: 24,
    freeMode: true,
    freeModeMomentum: false,
    autoplay: {
      delay: 0,
      disableOnInteraction: false
    },

    // Breakpoints for responsiveness
    breakpoints: {
      0: { // Mobile phones (0px and up)
        speed: 5000,
        slidesPerView: 1,
        spaceBetween: 12
      },
      480: { // Larger phones
        speed: 5000,
        slidesPerView: 1,
        spaceBetween: 16
      },
      768: { // Tablets
        speed: 5000,
        slidesPerView: 2,
        spaceBetween: 20
      },
      880: {
        slidesPerView:2,
        spaceBetween: 24
      },
      1024: {
        slidesPerView:5,
        spaceBetween: 24
      }
    }
  });


  // Testimonials slider: make sure it auto-scrolls even with few slides
  (function(){
    var $tw = $('#img__slider__wrapp');
    if (!$tw.length) return;
    var slideCount = $tw.children('.slide-item').length;
    if (slideCount === 0) return;
    var show = slideCount >= 2 ? 2 : 1;

    $tw.slick({
    dots: false,
    arrows: false,
    infinite: true,
    slidesToShow: show,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 3000, // continuous
    speed: 3000,
    cssEase: 'linear',
    pauseOnHover: false,
    pauseOnFocus: false,
    swipe: false,
    responsive: [
      {
        breakpoint: 1201,
        settings: {
          slidesToShow: 1,
        }
      },
      {
        breakpoint: 1025,
        settings: {
          slidesToShow: 1,
        }
      },
      {
        breakpoint: 881,
        settings: {
          slidesToShow: 1,
        }
      }
    ]
    });
  })();

  // External navigation buttons for testimonials slider
  $(document).on('click', '.slider-nav.next', function(){
    $('#img__slider__wrapp').slick('slickNext');
  });
  $(document).on('click', '.slider-nav.prev', function(){
    $('#img__slider__wrapp').slick('slickPrev');
  });


  function isScrolledIntoView(elem) {
    var docViewTop = $(window).scrollTop();
    var docViewBottom = docViewTop + $(window).height();
    var elemTop = $(elem).offset().top;
    var elemBottom = elemTop + $(elem).height();
    return ((elemBottom <= docViewBottom));
  }
  function countUp() {
    $('.counter').each(function () {
      var $this = $(this),
        countTo = $this.attr('data-count');
      ended = $this.attr('ended');

      if (ended != "true" && isScrolledIntoView($this)) {
        $({ countNum: $this.text() }).animate({
          countNum: countTo
        },
          {
            duration: 2500,
            easing: 'swing',
            step: function () {
              $this.text(Math.floor(this.countNum));
            },
            complete: function () {
              $this.text(this.countNum);
            }
          });
        $this.attr('ended', 'true');
      }
    });
  }
  if (isScrolledIntoView(".counter")) {
    countUp();
  }
  $(document).scroll(function () {
    if (isScrolledIntoView(".counter")) {
      countUp();
    }
  });

})(jQuery)


$('.carousel-inner').slick({
    rows: 2, // Specifies the number of rows
    slidesPerRow: 2, // Specifies the number of slides per row
    dots: false,
    arrows: true,
    infinite: false,
    speed: 300,
    slidesToShow: 4, // This should be a multiple of slidesPerRow (e.g., 2 rows * 3 slides/row = 6 slides)
    slidesToScroll: 4 // This should also be a multiple of slidesPerRow
  });



