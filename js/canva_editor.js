window.onload = function () {
  <script>
window.onload = function () {
  function addText() {
    const canvas = document.getElementById("canvas");
    const text = document.createElement("div");
    text.contentEditable = true;
    text.innerText = "Edit me!";
    text.style.color = document.getElementById("fontColor").value;
    text.style.fontFamily = document.getElementById("fontSelect").value;
    text.style.fontSize = "24px";
    text.style.position = "absolute";
    text.style.top = "100px";
    text.style.left = "100px";
    makeDraggable(text);
    canvas.appendChild(text);
  }

  document.getElementById("uploadImage").addEventListener("change", function (e) {
    const file = e.target.files[0];
    const reader = new FileReader();
    reader.onload = function (event) {
      const img = document.createElement("img");
      img.src = event.target.result;
      img.style.width = "150px";
      img.style.position = "absolute";
      img.style.top = "150px";
      img.style.left = "150px";
      makeDraggable(img);
      document.getElementById("canvas").appendChild(img);
    };
    reader.readAsDataURL(file);
  });

  function changeBackground() {
    const color = document.getElementById("bgColor").value;
    document.getElementById("canvas").style.background = color;
  }

  function makeDraggable(el) {
    el.style.position = "absolute";
    el.onmousedown = function (e) {
      const shiftX = e.clientX - el.getBoundingClientRect().left;
      const shiftY = e.clientY - el.getBoundingClientRect().top;
      el.style.zIndex = 1000;

      function moveAt(pageX, pageY) {
        el.style.left = pageX - shiftX + 'px';
        el.style.top = pageY - shiftY + 'px';
      }

      function onMouseMove(e) {
        moveAt(e.pageX, e.pageY);
      }

      document.addEventListener('mousemove', onMouseMove);

      el.onmouseup = function () {
        document.removeEventListener('mousemove', onMouseMove);
        el.onmouseup = null;
      };
    };
  }

  // ✅ Template Adder (For Editor, not Canvas)
  window.addTemplate = function () {
    const editor = document.getElementById('editor');

    const templateWrapper = document.createElement('div');
    templateWrapper.style.border = '2px dashed #aaa';
    templateWrapper.style.padding = '15px';
    templateWrapper.style.margin = '20px 0';
    templateWrapper.style.background = '#fff';

    const heading = document.createElement('div');
    heading.className = 'editable';
    heading.contentEditable = true;
    heading.style.fontSize = '30px';
    heading.style.fontWeight = 'bold';
    heading.innerText = 'Template Heading';

    const subtext = document.createElement('div');
    subtext.className = 'editable';
    subtext.contentEditable = true;
    subtext.style.fontSize = '18px';
    subtext.innerText = 'Template description text goes here...';

    const img = document.createElement('img');
    img.src = 'https://via.placeholder.com/400x200?text=Template+Image';
    img.style.maxWidth = '100%';
    img.style.marginTop = '10px';

    templateWrapper.appendChild(heading);
    templateWrapper.appendChild(subtext);
    templateWrapper.appendChild(img);

    editor.appendChild(templateWrapper);
  };

  // Expose addText globally if using button onclick
  window.addText = addText;
  window.changeBackground = changeBackground;
};
</script>

}
