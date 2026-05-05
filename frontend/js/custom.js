$(document).ready(function() {
  var app = $.spapp({
    pageNotFound: 'error_404',
    templateDir: 'tpl/',
    defaultView: 'home'
  });

  app.route({ view: 'home', load: 'home.html' });
  app.route({ view: 'about', load: 'about.html' });
  app.route({ view: 'services', load: 'services.html' });
  app.route({ view: 'contact', load: 'contact.html' });
  app.route({ view: 'sign_in', load: 'sign_in.html' });
  app.route({ view: 'register', load: 'register.html' });

  


  app.route({
    view: 'booking',
    load: 'booking.html',
    onReady: function () {
      console.log("Booking page loaded, initializing form...");
      BookingService.init();
      initFlatpickr(); 
      loadUserBookings();
    }
  });


  app.route({
  view: 'register',
  load: 'register.html',
  onReady: function () {

    $("#register-form").validate({
      rules: {
        name: { required: true, minlength: 2 },
        surname: { required: true, minlength: 2 },
        username: { required: true, email: true },
        password: { required: true, minlength: 3, maxlength: 16 },
        "confirm-password": { equalTo: "#password" }
      },
      messages: {
        name: { required: 'Please enter your first name' },
        surname: { required: 'Please enter your last name' },
        username: {
          required: 'Please enter your email',
          email: 'Please enter a valid email address'
        },
        password: {
          required: 'Please enter your password',
          minlength: 'Password must be at least 3 characters long',
          maxlength: 'Password cannot be longer than 16 characters'
        },
        "confirm-password": {
          equalTo: 'Passwords do not match'
        }
      }
    });

    $("#register-form").on("submit", function (e) {
      e.preventDefault();
      console.log("[UserService] Register form submitted");

      if (!$("#register-form").valid()) {
        console.warn("[UserService] Register form validation failed");
        return;
      }

      const entity = Object.fromEntries(new FormData(this).entries());
      console.log("Raw registration form data:", entity);

      delete entity["confirm-password"];
      console.log("Cleaned registration entity:", entity);

      UserService.register(entity);
    });
  }
});



  app.run();
});
