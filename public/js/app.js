$('#convert').on('click', function () {
  const input = { euros: $('#euros').val(), currency: $('#currency').val() };

  $.ajax({ url: 'api/convert.php', data: input, dataType: 'json' })
    .done(function (data) {
      $('#result').text(data.result + ' ' + data.currency);
    })
    .fail(function () {
      $('#result').text('Something went wrong.');
    });
});
