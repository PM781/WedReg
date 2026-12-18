$(document).ready(function () {
  $('#arrival-box, #done-section').hide();
  loadFunctions();

  // get the functions from the database as JSON and add them to the table
  function loadFunctions() {
    $.getJSON('php/get_functions.php')
      .done(function (functions) {
        $('#functions').empty();
        $.each(functions, function (i, item) {
          $('#functions').append(
            '<tr>' +
              '<td><input type="checkbox" name="functions[]" id="' + item.id + '" value="' + item.id + '"></td>' +
              '<td><label for="' + item.id + '">' + item.name + '</label></td>' +
              '<td>' + item.date + '</td>' +
              '<td>' + item.time + '</td>' +
              '<td class="hide-small">' + item.place + '</td>' +
            '</tr>'
          );
        });
      })
      .fail(function () {
        $('#functions').html('<tr><td colspan="5">Could not load the functions. Please refresh the page.</td></tr>');
      });
  }

  // clicking anywhere on a row ticks it
  $('#functions').on('click', 'tr', function (e) {
    if (!$(e.target).is('input, label')) {
      $(this).find('input').trigger('click');
    }
  });

  $('#functions').on('change', 'input', function () {
    updateRows();
    showError('functions', '');
  });

  $('#select-all').on('change', function () {
    $('#functions input').prop('checked', this.checked);
    updateRows();
    showError('functions', '');
  });

  function updateRows() {
    $('#functions tr').each(function () {
      $(this).toggleClass('picked', $(this).find('input').is(':checked'));
    });
    const total = $('#functions input').length;
    $('#select-all').prop('checked', total > 0 && $('#functions input:checked').length === total);
  }

  $('#stay').on('change', function () {
    if (this.checked) {
      $('#arrival-box').slideDown(200);
    } else {
      $('#arrival-box').slideUp(200);
      $('#arrival').val('');
      showError('arrival', '');
    }
  });

  $('#message').on('input', function () {
    $('#count').text($(this).val().length);
  });

  // remove the error once the guest starts fixing it
  $('#register-form').on('input change', 'input, select, textarea', function () {
    if (this.name && this.name !== 'functions[]') {
      showError(this.name, '');
    }
  });

  function showError(field, text) {
    $('.error[data-for="' + field + '"]').text(text);
    $('#' + field).toggleClass('invalid', text !== '');
  }

  function showErrors(errors) {
    $.each(errors, showError);
    // take the guest to the first mistake
    const first = $('.error[data-for]').filter(function () {
      return $(this).text() !== '';
    }).first();
    first.closest('.field').find('input, select, textarea').first().trigger('focus');
  }

  function validate() {
    const errors = {};
    const phone = $('#phone').val().replace(/[\s-]/g, '').replace(/^(\+91|0)(?=\d{10}$)/, '');
    const people = Number($('#people').val());
    const arrival = $('#arrival').val();

    if ($('#name').val().trim().length < 3) {
      errors.name = 'Enter your full name';
    }
    if (!/^[6-9]\d{9}$/.test(phone)) {
      errors.phone = 'Enter a 10 digit mobile number';
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($('#email').val().trim())) {
      errors.email = 'Enter a valid email address';
    }
    if ($('#side').val() === '') {
      errors.side = 'Choose a side';
    }
    if (!Number.isInteger(people) || people < 1 || people > 10) {
      errors.people = 'Enter a number from 1 to 10';
    }
    if ($('#functions input:checked').length === 0) {
      errors.functions = 'Pick at least one function';
    }
    if ($('input[name="food"]:checked').length === 0) {
      errors.food = 'Choose a food preference';
    }
    if ($('#stay').is(':checked') && (arrival < '2027-02-11' || arrival > '2027-02-14')) {
      errors.arrival = 'Choose a date from 11 to 14 February 2027';
    }
    return errors;
  }

  $('#register-form').on('submit', function (e) {
    e.preventDefault();
    $('#form-error').text('');

    const errors = validate();
    if (!$.isEmptyObject(errors)) {
      showErrors(errors);
      return;
    }

    $('#submit').prop('disabled', true).text('Saving...');

    $.ajax({
      url: 'php/register.php',
      type: 'POST',
      data: $(this).serialize(),
      dataType: 'json'
    })
      .done(function (response) {
        showSummary(response.guest);
      })
      .fail(function (xhr) {
        const response = xhr.responseJSON || {};
        $('#form-error').text(response.message || 'Could not reach the server. Please try again.');
        if (response.errors) {
          showErrors(response.errors);
        }
      })
      .always(function () {
        $('#submit').prop('disabled', false).text('Register');
      });
  });

  function showSummary(guest) {
    const rows = {
      'Registration no.': guest.id,
      'Mobile': guest.phone,
      'People': guest.people,
      'Functions': guest.functions.join(', '),
      'Food': guest.food,
      'Room': guest.arrival ? 'Yes, from ' + guest.arrival.split('-').reverse().join('-') : 'Not needed'
    };

    $('#done-name').text(guest.name);
    $('#summary').empty();
    $.each(rows, function (label, value) {
      $('<tr>').append($('<th>').text(label), $('<td>').text(value)).appendTo('#summary');
    });

    $('#form-section').fadeOut(200, function () {
      $('#done-section').fadeIn(200);
      window.scrollTo(0, 0);
    });
  }

  $('#another').on('click', function () {
    $('#register-form')[0].reset();
    $('#done-section').fadeOut(200, function () {
      $('#form-section').fadeIn(200);
    });
  });

  // runs for the Clear button and for "Register another family"
  $('#register-form').on('reset', function () {
    $('.error').text('');
    $('.invalid').removeClass('invalid');
    $('#arrival-box').hide();
    $('#count').text('0');
    // wait for the browser to untick the boxes first
    setTimeout(updateRows, 0);
  });
});
