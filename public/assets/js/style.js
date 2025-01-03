$(document).ready(function () {

  //START CHANGE LANGUAGE STYLESHEET
  const localeLanguage = localStorage.getItem('locale');
  let stylesheet = $('#languageStyle');
  const myanstyle = 'assets/css/myanstyle.css';
  const engstyle = 'assets/css/engstyle.css';

  let hrefvalue = (localeLanguage == null) ? myanstyle : (localeLanguage == 'my') ? myanstyle : engstyle;
  stylesheet.attr('href', hrefvalue);

  $('#btnMyan,#btnMyanSidebar').click(function () {
    stylesheet.attr('href', 'assets/css/myanstyle.css');
    localStorage.setItem('locale', 'my');
    $.get('/locale/my', function () {
      let currenturl = location.href;
      let newurl = currenturl.replace('/en', '/my');
      window.location.href = newurl;
    });
  });

  $('#btnEng,#btnEngSidebar').click(function () {
    stylesheet.attr('href', 'assets/css/engstyle.css');
    localStorage.setItem('locale', 'en');
    $.get('/locale/en', function () {
      let currenturl = location.href;
      let newurl = currenturl.replace('/my', '/en');
      window.location.href = newurl;
    });
  });
  // END CHANGE LANGUAGE STYLESHEET


  if (window.matchMedia("(min-width:992px)").matches) {
    $('.sub-categories').addClass('dropdown-menu');
  }

  $('[data-bs-toggle="tooltip"]').tooltip({
    html:true,
  });

  $('#navbarContent .nav-link').click(function (e) {
    $('.navbar-collapse').collapse('hide');
  });

  //collapse nav close
  $('.btn-close').click(function () {
    $('.navbar-collapse').collapse('hide');
  });

  //modal auth
  $('#registerLink').on('click', function () {
    $(this).hide();
    $('#loginLink').show();

    $('#authModal .card-title').text("Register");
    $('#authModal .modal-footer span').text("Already have an account?");

    $('#loginForm').hide();
    $('#registerForm').show();

  });

  $('#loginLink').on('click', function () {
    $(this).hide();
    $('#registerLink').show();

    $('#authModal .card-title').text("Login");
    $('#authModal .modal-footer span').text("Create account?");

    $('#registerForm').hide();
    $('#loginForm').show();

  });
  // end modal auth

  $('.show-modal').click(function (event) {
    event.preventDefault();
    $('.modal-quickview').modal('show');
  });

  $('#decreaseBtn').click(() => {
    let dec = $('#quantity').val();
    dec = (dec > 1) ? --dec : 1;
    $('#quantity').val(dec);
  });

  $('#increaseBtn').click(() => {
    const inStock = $('#inStock').text();
    let quantity = $('#quantity').val();
    quantity = (+quantity < +inStock) ? ++quantity : inStock;
    $('#quantity').val(quantity);
  });

  toggleNav();
  carouselControl();
  shopItemScale();

});

function toggleNav() {
  if (window.matchMedia("(min-width:992px)").matches) {
    $(window).scroll(() => {
      const myDiv = $('.autohide');
      const languages = $('#language-bar');
      if ($(window).scrollTop() > 0) {
        myDiv.addClass('hidden-nav');
        languages.css('border-bottom', '1px solid #dbe8d8');
      } else {
        myDiv.removeClass('hidden-nav');
        languages.css('border', 'none');
      }
    });
  }
}

function carouselControl() {
  if (window.matchMedia("(min-width: 450px)").matches) {

    var multipleCardCarousel = document.querySelector(".carousel-plant,.carousel-blog");

    var cardWidth = $(".carousel-plant .carousel-item").width();
    var scrollPosition;

    var positions = {
      "carousel1": 0,
      "carousel2": 0,
      "carousel3": 0,
      "carouselToday": 0,
      "carouselPreOrder": 0,
      "carouselLatestBlog": 0,
    };

    $(".carousel-plant .carousel-control-next,.carousel-blog .carousel-control-next").on("click", function () {

      var carouselWidth = $(this).siblings('.carousel-inner')[0].scrollWidth;
      var cardWidth = $(this).siblings('.carousel-inner').find('.carousel-item').width();

      var id = $(this).parent().attr("id");
      switch (id) {
        case "carousel1": scrollPosition = positions["carousel1"];
          break;
        case "carousel2": scrollPosition = positions["carousel2"];
          break;
        case "carousel3": scrollPosition = positions["carousel3"];
          break;
        case "carouselToday": scrollPosition = positions["carouselToday"];
          break;
        case "carouselPreOrder": scrollPosition = positions["carouselPreOrder"];
          break;
        case "carouselLatestBlog": scrollPosition = positions["carouselLatestBlog"];
          break
        default: console.log("carousel...");
      }


      if (scrollPosition < carouselWidth - (cardWidth * 4)) {
        positions[id] += cardWidth;
        $(this).siblings('.carousel-inner').animate(
          { scrollLeft: positions[id] },
          400
        );
      }
    });


    $(".carousel-plant .carousel-control-prev,.carousel-blog .carousel-control-prev").on("click", function () {

      // var carouselWidth = $(this).siblings('.carousel-inner')[0].scrollWidth;
      var cardWidth = $(this).siblings('.carousel-inner').find('.carousel-item').width();

      var id = $(this).parent().attr("id");

      if (positions[id] > 0) {
        positions[id] -= cardWidth;
        $(this).siblings('.carousel-inner').animate(
          { scrollLeft: positions[id] },
          400
        );
      }
    });

  } else {
    $(multipleCardCarousel).addClass("slide");
  }
}

//image gallery carousel => scale and rotate imgae on mouse event
function shopItemScale() {
  $('.img-box').mousemove(function (event) {
    var parentOffset = $(this).offset();
    var containerWidth = $(this).width();
    var containerHeight = $(this).height();
    var imageWidth = $('.img-scale').width();
    var imageHeight = $('img-scale').height();
    var relX = event.pageX - parentOffset.left;
    var relY = event.pageY - parentOffset.top;

    if (relX >= 0 && relX <= containerWidth && relY >= 0 && relY <= containerHeight) {
      // Constrain the image within the container
      var left = Math.min(Math.max(relX, 0), containerWidth - imageWidth);
      var top = Math.min(Math.max(relY, 0), containerHeight - imageHeight);

      $('.img-scale').css({
        transform: 'scale(3)',
        left: left + 'px',
        top: top + 'px'
      });
    }
  });

  $('.img-box').on('mouseenter', function () {
    $('.img-scale').css('transform', 'scale(2)');
  }).on('mouseleave', function () {

    setTimeout(() => {
      $('.img-scale').css({
        'transform': 'scale(2)',
        'left': '50%',
        'transform': 'translateX(-50%)'
      });
    }, 1500);
  });

  $('.thumnail .img-fluid').click(function () {
    $('.thumnail .img-fluid').removeClass('active');
    $(this).addClass('active');
  });

}

//footer
if (window.matchMedia("(min-width:992px)").matches) {
  $("footer .nav").show();
} else {
  $("footer .nav,footer p").hide();
  $("#btnAboutus,#btnContact,#btnAccount,#btnVisit").css({
    'text-align' : 'left',
    'border' : '1px solid #f1f1f1',
    'padding': '5px 10px',
  });
  $('#btnContact').click(function () {
    $('#contentContact').fadeToggle();
  });
  $('#btnAccount').click(function () {
    $('#contentAccount').fadeToggle();
  });
  $('#btnVisit').click(function () {
    $('#contentVisit').fadeToggle();
  });
  $('#btnAboutus').click(function () {
    $('#contentAboutus').fadeToggle();
  });
}




