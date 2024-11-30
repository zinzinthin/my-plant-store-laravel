$(document).ready(function () {

  $('[data-bs-toggle="tooltip"]').tooltip();

  $('#navbarContent .nav-link').click(function (e) {

    e.preventDefault();

    $('#navbarContent .nav-link').removeClass('active');
    $(this).addClass('active');
    
    $('.navbar-collapse').collapse('hide');

    let url = $(this).attr('href');

    switchContent(url);
  });

  //collapse nav close
  $('.btn-close').click(function () {
    $('.navbar-collapse').collapse('hide');
  });
  
  //for default page that without loading data by ajax
  toggleNav();
  carouselControl();
  quickViewModal();
  clickContent();

});

function toggleNav() {
  if (window.matchMedia("(min-width:992px)").matches) {
    $(window).scroll(() => {
      const myDiv = $('.autohide');
      if ($(window).scrollTop() > 0) {
        myDiv.addClass('hidden-nav');
      } else {
        myDiv.removeClass('hidden-nav');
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
      "carouselFlower": 0,
      "carouselAnnual": 0,
      "carouselPerennial": 0,
      "carouselToday": 0,
      "carouselPreOrder": 0,
      "carouselLatestBlog": 0,
    };

    $(".carousel-plant .carousel-control-next,.carousel-blog .carousel-control-next").on("click", function () {

      var carouselWidth = $(this).siblings('.carousel-inner')[0].scrollWidth;
      var cardWidth = $(this).siblings('.carousel-inner').find('.carousel-item').width();

      var id = $(this).parent().attr("id");
      switch (id) {
        case "carouselFlower": scrollPosition = positions["carouselFlower"];
          break;
        case "carouselAnnual": scrollPosition = positions["carouselAnnual"];
          break;
        case "carouselPerennial": scrollPosition = positions["carouselPerennial"];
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

function quickViewModal() {
  $('.show-modal').click(function (event) {
    event.preventDefault();
    $('.modal-quickview').modal('show');
  });
}

function clickContent() {
  //.plant-type .card-link,.link-shop-detail,.shop-detail,.card-blog a,.dropdown-item,.auth a
  $('a').click(function (e) {

    e.preventDefault();

    let url = $(this).attr('href');
    let activeurl;
    switch (url) {
      case "shop-detail.php":
        activeurl = 'shop.php';
        break;

      case "blog-detail.php":
        activeurl = 'blog.php';
        break;

      default:
        activeurl = '';

    }

    $('#navbarContent .nav-link').removeClass('active');
    $(`#navbarContent .nav-link[href="${activeurl}"]`).addClass('active');
    $('.navbar-collapse').collapse('hide');
    switchContent(url);
  });
}

function switchContent(url) {
  $.ajax({
    url: url,
    type: 'GET',
    success: function (respone) {

      $('.content').html(respone);

      toggleNav();
      carouselControl();
      quickViewModal();
      clickContent();
      shopItemScale();

    },
    error: function (xhr, status, error) {
      $('.content').html("<p class='text-center fs-3 mt-5'>Content not found....</p>");
    }
  });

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
        left: left + 'px',
        top: top + 'px'
      });

      $('.img-scale').addClass('scaled'); // Add scaling and 360-degree rotation class
    }
  });

  $('.img-box').mouseleave(function () {
    $('.img-scale').removeClass('scaled scaled-4x'); // Remove scaling and rotation when the mouse leaves the container
  });

  $('.img-scale').mouseenter(function () {
    $(this).addClass('scaled-4x');
  });

  $('.img-scale').mouseleave(function () {
    $(this).removeClass('scaled-4x');
  });

  $('.thumnail .img-fluid').click(function () {
    $('.thumnail .img-fluid').removeClass('active');
    $(this).addClass('active');
  });

}



