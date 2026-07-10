function berhasil(pesan) {
  Swal.fire({
    icon: "success",

    title: "Berhasil",

    text: pesan,

    timer: 1500,

    showConfirmButton: false,
  });
}

function gagal(pesan) {
  Swal.fire({
    icon: "error",

    title: "Oops",

    text: pesan,
  });
}

$(document).ajaxStart(function () {
  $("#loading").show();
});

$(document).ajaxStop(function () {
  $("#loading").hide();
});
$(document).ready(function () {
  $("#table").DataTable({
    responsive: true,

    pageLength: 5,
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const sidebar = document.querySelector(".sidebar");

  const main = document.querySelector(".main");

  const toggle = document.querySelector(".toggle-btn");

  toggle.addEventListener("click", function () {
    if (window.innerWidth <= 768) {
      sidebar.classList.toggle("show");
    } else {
      sidebar.classList.toggle("collapsed");

      main.classList.toggle("expand");
    }
  });
});
