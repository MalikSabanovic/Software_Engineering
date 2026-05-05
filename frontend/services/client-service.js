const ClientLoader = {
  loadServices: function () {
    RestClient.get("api/services", function (services) {
      let html = "";
      services.forEach((service, index) => {
        const delay = 100 * (index + 1);
        const formattedPrice = service.name.toLowerCase().includes("ski school")
          ? `<sup>KM</sup>${service.price}<span> / week</span>`
          : `<sup>KM</sup>${service.price}<span> / hour</span>`;
        html += `
          <div class="col-xl-3 col-lg-6" data-aos="fade-up" data-aos-delay="${delay}">
            <div class="pricing-item">
              <h3>${service.name}</h3>
              <h4>${formattedPrice}</h4>
              <ul>
                <li>${service.description || '...'}</li>
                <li>${service.description || '...'}</li>
                <li>${service.description || '...'}</li>
              </ul>
              <div class="btn-wrap">
                <a href="#booking" class="btn-buy">Book Now</a>
              </div>
            </div>
          </div>`;
      });
      $("#pricing-cards").html(html);
    }, function (err) {
      console.error("Failed to load pricing plans", err);
      $("#pricing-cards").html("<p>Error loading services.</p>");
    });
  },



  loadInstructors: function () {
    RestClient.get("users/instructor", function (instructors) {
      let html = "";
      const staticImages = {
        "Vedad Saric": "Vedad.jpg",
        "Haris Saric": "Haris.jpg",
        "Ilma Catic": "Ilma.jpg",
        "Iman Sijercic": "Iman.jpg",
        "Tin Marincic": "Tin.jpg",
        "Muhamed Saric": "Saka.jpg"
      };
      instructors.forEach((instructor, index) => {
        const fullName = `${instructor.name} ${instructor.surname}`;
        const imgFile = staticImages[fullName] || "default.jpg";
        const delay = 100 * (index + 1);
        html += `
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="${delay}">
            <div class="team-member d-flex align-items-start">
              <div class="pic"><img src="assets/img/team/${imgFile}" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4>${fullName}</h4>
                <span>${instructor.licence} Instructor</span>
                <a href="#booking" class="btn btn-primary">Book Now</a>
              </div>
            </div>
          </div>`;
      });
      $("#team-list").html(html);
    }, function (err) {
      console.error("Failed to load instructors", err);
      $("#team-list").html("<p class='text-center'>Unable to load instructors.</p>");
    });
  },



};
