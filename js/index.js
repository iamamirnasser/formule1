import "../css/style.scss";

document.addEventListener("touchstart", function () {}, true);

const season = document.querySelector(".season");
const seasonMenu = document.querySelector(".season > ul");

const sort = document.querySelector(".sort");
const sortMenu = document.querySelector(".sort > ul");

season.onclick = function () {
  console.log("klik");
  seasonMenu.classList.toggle("mobile");
};

sort.onclick = function () {
  console.log("klik");
  sortMenu.classList.toggle("mobile");
};
