const icon_picker = document.querySelector(".icon_picker");

// MESAGE
function showAlert(message, type) {
  const container = document.querySelector(".alerto");

  if (type === "success") {
    container.innerHTML = `
    <div class="alert ${type}">
      <i class="bi bi-check-circle"></i>
      ${message}
    </div>
  `;
  } else {
    container.innerHTML = `
    <div class="alert ${type}">
      <i class="bi bi-x-circle"></i>
      ${message}
    </div>
  `;
  }

  container.classList.add("show");

  setTimeout(() => {
    container.classList.remove("show");
  }, 6000);
}

// GET ICON
function loadIcon() {
  fetch("../api/icon.php")
    .then((response) => response.json())
    .then((icons) => {
      icons.forEach((icon) => {
        let icon_id = icon.id;
        let icon_name = icon.name;
        let icon_path = icon.path;

        displayIcon(icon_id, icon_name, icon_path);
      });
    });
}

loadIcon();

// TAMPILIN ICON
function displayIcon(id, name, path) {
  const icon = document.createElement("div");
  icon.classList.add("icon");
  icon.addEventListener("click", () => {
    updateIcon(id);
  });

  const svgContainer = document.createElement("div");
  svgContainer.classList.add("svg");

  fetch(path)
    .then((response) => response.text())
    .then((svg) => {
      svgContainer.innerHTML = svg;
    });

  const label = document.createElement("p");
  label.textContent = name;

  if (id && path.includes("/user/")) {
    const deleteBtn = document.createElement("button");

    deleteBtn.classList.add("delete-icon");
    deleteBtn.innerHTML = '<i class="bi bi-trash"></i>';

    deleteBtn.addEventListener("click", (e) => {
      e.stopPropagation();
      deleteIcon(id, icon);
    });

    icon.append(deleteBtn);
  }

  icon_picker.prepend(icon);
  icon.appendChild(svgContainer);
  icon.appendChild(label);
}

//PILIH ICON
function updateIcon(id) {
  fetch("../actions/updateIcon.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({
      icon: id,
    }),
  })
    .then((response) => response.text())
    .then((data) => {
      window.location.reload();
    })
    .catch((error) => console.error(error));
}

//HAPUS IOCN
async function deleteIcon(id, element) {
  if (!confirm("Yakin ingin menghapus icon ini?")) return;

  try {
    const response = await fetch("../actions/deleteIcon.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({
        icon: id,
      }),
    });

    const result = await response.json();

    if (!result.success) {
      showAlert(result.message, "danger");
      return;
    } else {
      showAlert(result.message, "success");
    }

    element.remove();
    showAlert(result.message, "success");
  } catch (error) {
    console.error("Delete error:", error);
    showAlert("Terjadi kesalahan saat menghapus icon.", "danger");
  }
}

//TAMPILIN ICON CONTOH
function loadXicon() {
  fetch("../api/note.php")
    .then((response) => response.json())
    .then((data) => {
      const iconPath = data.defaultIcon.file_name;
      console.log(iconPath);
      const icon = data.defaultIcon.path;
      const folder = document.querySelector(".folder_exmp");

      fetch(icon)
        .then((response) => {
          if (!response.ok) {
            throw new Error("SVG tidak ada");
          }

          return response.text();
        })
        .then((svg) => {
          folder.innerHTML = svg;
        })
        .catch((error) => console.error(error));
    });
}

loadXicon();

//USER UPLOAD ICON
document.querySelector(".add", ".icon").addEventListener("click", function () {
  iconFile.click();
});

const iconFile = document.querySelector("#iconFile");

const iconUpload = document.querySelector("#iconFile");

iconUpload.addEventListener("change", async () => {
  const file = iconUpload.files[0];

  if (!file) return;

  const formData = new FormData();
  formData.append("icon", file);

  try {
    const response = await fetch("../actions/uploadIcon.php", {
      method: "POST",
      body: formData,
    });

    const result = await response.json();

    if (!result.success) {
      showAlert(result.message, "danger");
      return;
    }

    if (result.success) {
      displayIcon(
        result.id,
        result.name,
        "../img/icon/user/" + result.file_name,
      );
    }

    console.log("Icon berhasil ditambahkan:", result);
  } catch (error) {
    console.error("Upload error:", error);
  }

  iconUpload.value = "";
});
