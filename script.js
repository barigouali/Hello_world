const brands = [
  { name: "DOCKER",  img: "photos/logo/dockerl.PNG" },
  { name: "SYM",     img: "photos/logo/syml.png" },
  { name: "PHOENIX", img: "photos/logo/phonixl.png" },
  { name: "REEF",    img: "photos/logo/reefl.png" }

];

let startIndex = 0;
const visibleCount = 3;

const container = document.getElementById("brand-container");
const leftArrow  = document.getElementById("left-arrow");
const rightArrow = document.getElementById("right-arrow");

function renderBrands() {
  container.innerHTML = ""; // clear old logos

  for (let i = 0; i < visibleCount; i++) {
    const index = (startIndex + i) % brands.length;
    const brand = brands[index];

    // Create link
    const link = document.createElement("a");
    link.href = `products.php?brand=${encodeURIComponent(brand.name)}`;
    link.title = brand.name;

    // Create image
    const img = document.createElement("img");
    img.src = brand.img;
    img.alt = brand.name;

    link.appendChild(img);
    container.appendChild(link);
  }
}

// Arrow controls
rightArrow.addEventListener("click", () => {
  startIndex = (startIndex + 1) % brands.length;
  renderBrands();
});

leftArrow.addEventListener("click", () => {
  startIndex = (startIndex - 1 + brands.length) % brands.length;
  renderBrands();
});

// Initial load
renderBrands();
