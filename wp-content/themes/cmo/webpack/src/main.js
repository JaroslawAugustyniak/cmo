import 'slick-carousel';
import 'bootstrap';
import 'magnific-popup';
import 'magnific-popup/dist/magnific-popup.css';

jQuery(window).scroll(scrollCheck);


function scrollCheck(){       
      // if (jQuery('#is_desctop').is(':visible')){
        if (jQuery(this).scrollTop() >= 50) {
            jQuery('body').addClass('scrolled');
        }
        else {
            jQuery('body').removeClass('scrolled');
        }
      // }
    
}

function scrollTo(hash){
  $('html, body').animate({
    scrollTop: $(hash).offset().top - 100
  }, 500);
}

jQuery(document).ready(function($){

    $('#search-trigger').on('click', function(){
      $(this).parent().toggleClass('active');
    });

    $('.image-link').magnificPopup({type:'image'});
  
    $('#djacc_trigger').click(function(){
      $('.djacc__panel').toggleClass('djacc__panel--active');
      return false;
    });

    $('.click-link').each(function(){
      $(this).click(function(){
        var url = $(this).find('a').attr('href');
        window.open(url, '_self');
      });
    });

    $('#scroll').on('click', function(){
      scrollTo($('#page'));
    });

    $('html').addClass('loaded');

    updateContent($('body'));


    $('a').each(function(){

      var h = $(this).attr('href');
      if(h){
        var hashArr = h.split("#");

        if(hashArr[1]){
          var hash = hashArr[1];
          $(this).click(function(){
            scrollTo('#'+hash);
            return false;
          })

        }
      }

    });

});



function updateContent(parent){
  $(parent).find('.slickSlider').each(function(){
    var ID = $(this).attr('id');
    var resp = $(this).attr('slick_per_page').split('_');
    var showDots = $(this).attr('slick_show_dots') && $(this).attr('slick_show_dots')=='1' ? true : false;
    var hideArrows = $(this).attr('slick_hide_arrows') && $(this).attr('slick_hide_arrows')=='1' ? false : true;
    var varWidth = $(this).attr('variable_width') && $(this).attr('variable_width')=='1' ? true : false;
    var center_mode = $(this).attr('center_mode') && $(this).attr('center_mode')=='0' ? false : true;
    var infinite = $(this).attr('infinite') && $(this).attr('infinite')=='0' ? false : true;
    var speed = $(this).attr('speed') ? $(this).attr('speed') : 5000;
    var fade = $(this).attr('fade') && $(this).attr('fade')=='1' ? true : false;
    var asNavFor = $(this).attr('asNavFor') ? $(this).attr('asNavFor') : false;
    var onClickGoTo = $(this).attr('onClickGoTo') && $(this).attr('onClickGoTo') == 1 ? true : false;

    

    var resp_1 = circumference(resp[0] ? resp[0] : 4);
    var resp_2 = circumference(resp[1] ? resp[1] : 3);
    var resp_3 = circumference(resp[2] ? resp[2] : 1);
    var resp_4 = circumference(resp[3] ? resp[3] : 1);

    console.log(ID, resp_4);

    var customArrows = $(this).attr('navigation') ? true : false;
    var prevArr = customArrows ? $('#'+$(this).attr('navigation')+' .slick-prev') : '<button class="slick-prev slick-arrow slick-disabled" aria-label="Previous" type="button" aria-disabled="true" style="">Previous</button>';
    var nextArr = customArrows ? $('#'+$(this).attr('navigation')+' .slick-next') : '<button class="slick-next slick-arrow slick-disabled" aria-label="Next" type="button" style="" aria-disabled="true">Next</button>';

    $('#'+ID).slick({
      dots: showDots,
      arrows: hideArrows,
      infinite: infinite,
      speed: 500,
      fade: fade,
      autoplay: false,
      autoplaySpeed: speed,
      variableWidth: varWidth,
      centerMode: false, 
      cssEase: 'linear',
      slidesToShow: resp_1,
      slidesToScroll: resp_1,
      prevArrow: prevArr,
      nextArrow: nextArr,
      pauseOnHover:true,
      asNavFor: asNavFor,
      focusOnSelect: onClickGoTo,

      responsive: [
        {
          breakpoint: 1200,
          settings: {
            dots: showDots,
            slidesToShow: resp_2,
            slidesToScroll: resp_2,
            infinite: infinite,
            variableWidth: false,
            variableWidth: false
          }
        },
        {
          breakpoint: 920,
          settings: {
            slidesToShow: resp_3,
            slidesToScroll: resp_3,
            variableWidth: false
          }
        },
        {
          breakpoint: 650,
          settings: {
            slidesToShow: resp_4,
            slidesToScroll: resp_4,
            centerMode: false, 
            variableWidth: true,
            fade: false
          }
        }

      ]
    }); 
  
  $('#'+ID).on('afterChange', slickInit);
  $('#'+ID).trigger('afterChange');

  $('#'+ ID).find('.slider-menu li').each(function(){
      $(this).on('click', function(){
        
          $('#'+ ID).slick('slickGoTo', $(this).attr('slider-index'));
          return false;
      });
  });
  
});
}

  function circumference(r) {
    if (Number.isNaN(Number.parseFloat(r))) {
      return 0;
    }
    return parseFloat(r) ;
  }

  function slickInit(slick, currentTarget){
    // console.log(currentTarget)
    // $(event.currentTarget).find('.loadAjax').each(function(){
    //     $(this).on('click', loadAjax);
    // });
  }