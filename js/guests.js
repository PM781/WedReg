$(document).ready(function () {
  // nothing to load on the login screen
  if ($('#guest-table').length === 0) {
    return;
  }

  let guests = [];
  loadGuests();

  function loadGuests() {
    $.ajax({ url: 'php/get_guests.php', dataType: 'json', cache: false })
      .done(function (data) {
        guests = data;
        showCounts();
        showGuests();
      })
      .fail(handleError);
  }

  function handleError(xhr) {
    if (xhr.status === 401) {
      location.reload(); // session ended, go back to the login screen
      return;
    }
    const response = xhr.responseJSON || {};
    alert(response.message || 'Could not reach the server. Please try again.');
  }

  function showCounts() {
    let total = 0;
    const counts = {};

    guests.forEach(function (guest) {
      total += guest.people;
      guest.functions.forEach(function (name) {
        counts[name] = (counts[name] || 0) + guest.people;
      });
    });

    $('#total').text('Total people coming: ' + total + ' (registrations: ' + guests.length + ')');
    $('#counts').empty();
    ['Haldi', 'Mehendi', 'Sangeet', 'Wedding', 'Reception'].forEach(function (name) {
      $('<li>').append($('<b>').text(counts[name] || 0), ' ' + name).appendTo('#counts');
    });
  }

  function showGuests() {
    const search = $('#search').val().trim().toLowerCase();
    const found = guests.filter(function (guest) {
      return guest.name.toLowerCase().includes(search) || guest.phone.includes(search);
    });

    $('#guests').empty();
    found.forEach(function (guest) {
      // .text() is used so that nobody can put html in their name or message
      const name = $('<td>').append($('<b>').text(guest.name));
      name.append($('<small>').text(guest.side + "'s side, " + guest.email));
      if (guest.arrival) {
        name.append($('<small>').text('Needs a room from ' + guest.arrival.split('-').reverse().join('-')));
      }
      if (guest.message) {
        name.append($('<small>').text('"' + guest.message + '"'));
      }

      $('<tr>')
        .append(
          $('<td>').text(guest.id),
          name,
          $('<td>').text(guest.phone),
          $('<td>').text(guest.people),
          $('<td>').text(guest.functions.join(', ')),
          $('<td>').text(guest.food),
          $('<td>').append($('<button type="button" class="delete">').text('Delete').data('guest', guest))
        )
        .appendTo('#guests');
    });

    $('#guest-table').toggle(found.length > 0);
    if (guests.length === 0) {
      $('#empty').text('Nobody has registered yet.');
    } else {
      $('#empty').text(found.length === 0 ? 'No guest matches your search.' : '');
    }
  }

  $('#search').on('input', showGuests);

  $('#guests').on('click', '.delete', function () {
    const guest = $(this).data('guest');
    if (!confirm('Delete the registration of ' + guest.name + '?')) {
      return;
    }
    $.post('php/delete_guest.php', { id: guest.id }, null, 'json')
      .done(loadGuests)
      .fail(handleError);
  });
});
