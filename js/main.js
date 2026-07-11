/* global twentyseventeenScreenReaderText */


	$(document).ready(function(){

 
  $('.burger').on('click', function() {
    
     $(this).toggleClass('close-burger');
     $('nav.home').toggleClass('open');
     console.log('test');
  });
  
  // Add class to mailto link
  // Needed to separate the disabling of the default action AND copy email to clipboard
  $('a[href^=mailto]').addClass('mailto-link');
  
  var mailto = $('.mailto-link');
  var messageCopy = 'Tap to copy email';
  var messageSuccess = 'Copied';
  
  mailto.append('<span class="mailto-message"></span>');
  $('.mailto-message').append(messageCopy);
  
  // Disable opening your email client. yuk.
  $('a[href^=mailto]').click(function() {
    return false; 
  })
  
  // On click, get href and remove 'mailto:' from value
  // Store email address in a variable.
  mailto.click(function() {
    var href = $(this).attr('href');
    var email = href.replace('mailto:', '');
    copyToClipboard(email);
    $('.mailto-message').empty().append(messageSuccess);
    setTimeout(function() {
      $('.mailto-message').empty().append(messageCopy);}, 2000); 
  });
  
 
});


// alert('hello');