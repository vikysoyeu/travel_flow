define(['jquery'], function($) {
    return function() {
        $(document).on('updateWeather', function(event, weatherData) {
            $.ajax({
                url: '/weatherforecast/getweather/getweather',
                type: 'POST',
                data: weatherData,
                dataType: 'json',
                success: function(response) {
                    var level2Children = $('#weather-block').children();
                    if (level2Children.length >= 2) {
                        level2Children.last().remove();
                    }
                    $('#weather-block').append(response.html);
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                    alert('Could not load weather data. Please try again.');
                }
            });
        });
    };
});


