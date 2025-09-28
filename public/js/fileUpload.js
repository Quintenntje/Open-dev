export default function fileUpload() {
  const uploadBox = document.querySelector(".file-input-info");
  const fileInput = document.querySelector(".file-input");
  const fileInputInfoText = document.querySelector(".file-input-info__text");

  uploadBox.addEventListener("click", () => {
    fileInput.click();
  });

  fileInput.addEventListener("change", () => {
    fileInputInfoText.textContent = fileInput.files[0].name;
  });
}
