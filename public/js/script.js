var lg = false;

function toggleMenu() {
  const nav = document.getElementById("ii");
  const menuBtn = document.getElementById("menueBtn");
  if (!nav || !menuBtn) return;

  const isOpen = nav.classList.toggle("show");
  menuBtn.classList.toggle("active");

  menuBtn.style.right = isOpen ? "270px" : "20px";
  menuBtn.style.transition = "0.3s ease-in-out";
  menuBtn.textContent = isOpen ? "✖" : "☰";

  updateNavPadding(nav, isOpen);
}

// تحديث padding حسب الحالة
function updateNavPadding(nav, isOpen) {
  if (!nav) return;

  if (lg && isOpen) {
    nav.style.paddingTop = "100px";
  } else if (!lg && isOpen) {
    nav.style.paddingTop = "20px";
  } else {
    nav.style.paddingTop = "0px";
  }
}

// إغلاق القائمة عند الضغط خارجها
document.addEventListener("click", function (event) {
  const nav = document.getElementById("ii");
  const menuBtn = document.getElementById("menueBtn");
  if (!nav || !menuBtn) return;

  if (
    nav.classList.contains("show") &&
    !nav.contains(event.target) &&
    event.target !== menuBtn
  ) {
    toggleMenu();
  }
});

function ishover(el){
  return el.matches(":hover");
}

function intr(log) {
  const divImg = document.getElementById("ii2");
  const nav = document.getElementById("ii");
  if (!divImg || !nav) return;

  lg = log; // مهم نحدث lg هنا

  if (log) {
    divImg.classList.remove("div2");

    divImg.classList.add("div3");

    if (window.innerWidth < 1020) {
      divImg.addEventListener("mouseenter", () => {
        nav.style.paddingTop = "230px";
      });

      divImg.addEventListener("mouseleave", () => {
        updateNavPadding(nav, nav.classList.contains("show"));
      });
    }
  } else {
    divImg.classList.add("div2");
    divImg.classList.remove("div3");
    updateNavPadding(nav, nav.classList.contains("show"));
  }
}

// تحديث القيم عند تغيير حجم الشاشة
window.addEventListener("resize", () => {
  const nav = document.getElementById("ii");
  if (!nav) return;

  const isOpen = nav.classList.contains("show");
  updateNavPadding(nav, isOpen);
});

function init() {
    const lSection =document.getElementById("lSection");
    if(lSection.childElementCount == 0){
      lSection.style.display = 'none';
    }
}

function addalert(status, message) {
    const container = document.getElementById('alert-container');

    // choose class based on status
    const className = status === true
        ? "alert alert-success"
        : "alert alert-danger";

    // inject a new alert div inside the container
    container.innerHTML = `
        <div class="${className}" role="alert">
            <p> ${message}</p>
        </div>
    `;
}

