$(function () {
  function showMessage(text, type) {
    $('#message').attr('class', 'alert alert-' + type).text(text);
  }

  function load() {
    $('#holidays').empty();
    showMessage('Loading...', 'secondary');

    // Calls OUR endpoint only; the server calls the public API.
    $.ajax({
      url: 'api/holidays.php',
      data: { country: $('#country').val(), year: $('#year').val() },
      dataType: 'json'
    })
      .done(function (data) {
        if (data.holidays.length === 0) {
          showMessage('No holidays found.', 'warning');
          return;
        }

        if (data.next) {
          showMessage('Next holiday: ' + data.next.name + ' on ' + data.next.date, 'info');
        } else {
          $('#message').addClass('d-none');
        }

        data.holidays.forEach(function (holiday) {
          $('<tr>')
            .append($('<td>').text(holiday.date))
            .append($('<td>').text(holiday.name))
            .append($('<td>').text(holiday.localName))
            .appendTo('#holidays');
        });
      })
      .fail(function (xhr) {
        showMessage(xhr.responseJSON?.error || 'Something went wrong.', 'danger');
      });
  }

  $('#year').val(new Date().getFullYear());
  $('#search').on('submit', function (event) {
    event.preventDefault();
    load();
  });
  load();
});
