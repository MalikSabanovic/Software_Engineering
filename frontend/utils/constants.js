let Constants = {
  PROJECT_BASE_URL:
    location.hostname === "localhost" || location.hostname === "127.0.0.1"
      ? "http://localhost/TinMarincic/Software_Engineering_release_3/backend/"
      : "https://unisport-9kjwi.ondigitalocean.app/",
  USER_ROLE: "user",
  ADMIN_ROLE: "admin",
  INSTRUCTOR_ROLE: "instructor"
};
