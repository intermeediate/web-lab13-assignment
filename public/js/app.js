// The page only talks to OUR backend (api/...). The backend talks to the public API.
function showWeather() {
  const city = $('#city').val();
  $('#result').text('Loading…');
  $.ajax({ url: 'api/weather.php', data: { city: city }, dataType: 'json' })
    .done(function (w) {
      $('#result').empty().append(
        $('<h2 class="h4">').text(w.city),
        $('<p class="display-6 mb-1">').text(w.temperature + ' °C'),
        $('<p class="mb-0">').text(w.description + ' · wind ' + w.wind + ' km/h')
      );
    })
    .fail(function (xhr) {
      const msg = xhr.responseJSON ? xhr.responseJSON.error : 'The server did not answer.';
      $('#result').empty().append($('<p class="text-danger mb-0">').text(msg));
    });
}

$(function () {
  $('#load').on('click', showWeather);
  $.getJSON('api/health.php', function (h) { $('#version').text(h.commit); });
  showWeather();
});
