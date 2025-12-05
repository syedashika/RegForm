// script.js
$(function(){
  $('#regForm').on('submit', function(){
    $('#submitBtn').prop('disabled', true).text('Submitting...');
  });
});
