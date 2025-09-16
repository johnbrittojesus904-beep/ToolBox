<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>🖌️ Canva Editor</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
    }

    /* Home Button from Uiverse */
    .home-button {
      position: absolute;
      top: 20px;
      left: 20px;
      display: flex;
      align-items: center;
      background-color: #007BFF;
      color: white;
      text-decoration: none;
      padding: 10px 18px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
      font-weight: bold;
      z-index: 9999;
      transition: background 0.3s ease, transform 0.3s ease;
    }

    .home-button:hover {
      background-color: #0056b3;
      transform: translateY(-2px);
    }

    .home-icon {
      display: flex;
      align-items: center;
      margin-right: 8px;
    }

    .home-icon svg {
      width: 24px;
      height: 24px;
      stroke: white;
    }

    .toolbar {
      background-color: #007BFF;
      color: white;
      padding: 15px 20px;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 10px;
      margin-top: 80px;
    }

    .toolbar select,
    .toolbar input[type="color"],
    .toolbar button {
      padding: 8px 12px;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
    }

    .toolbar button:hover {
      background-color: #0056b3;
      color: white;
    }

    #editor {
      width: 90%;
      max-width: 1000px;
      height: 500px;
      background-color: #fff;
      border: 2px dashed #ccc;
      margin: 20px auto;
      padding: 20px;
      overflow: auto;
      position: relative;
    }

    .editable {
      min-height: 100px;
      outline: none;
      margin-bottom: 10px;
    }

    .uploaded-image {
      position: relative;
      display: inline-block;
      margin: 10px;
    }

    .uploaded-image img {
      max-width: 300px;
      display: block;
    }

    .img-controls {
      position: absolute;
      top: 5px;
      left: 5px;
      display: flex;
      gap: 5px;
      z-index: 10;
    }

    .img-controls button {
      padding: 3px 6px;
      font-size: 10px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      background-color: rgba(0, 0, 0, 0.7);
      color: white;
    }

    .img-controls button:hover {
      background-color: red;
    }
  </style>
</head>
<body>

  <!-- ✅ Home Button -->
  <a class="home-button" href="index.php">
    <span class="home-icon">
      <svg viewBox="0 0 24 24" fill="none">
        <path d="M3 9.85714L12 3L21 9.85714V20C21 20.5304 20.7893 21.0391 20.4142 21.4142C20.0391 21.7893 19.5304 22 19 22H5C4.46957 22 3.96086 21.7893 3.58579 21.4142C3.21071 21.0391 3 20.5304 3 20V9.85714Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M9 22V12H15V22" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </span>
    <span class="home-text">Home</span>
  </a>

  <!-- ✅ Toolbar -->
  <div class="toolbar">
    <select id="fontFamily">
      <option value="Arial">Arial</option>
      <option value="Courier New">Courier New</option>
      <option value="Georgia">Georgia</option>
      <option value="Times New Roman">Times New Roman</option>
      <option value="Verdana">Verdana</option>
    </select>

    <select id="fontSize">
      <option value="16px">16px</option>
      <option value="20px">20px</option>
      <option value="24px">24px</option>
      <option value="30px">30px</option>
    </select>

    <input type="color" id="textColor" title="Text Color">
    <input type="color" id="bgColor" title="Background Color">

    <button onclick="addTextBox()">Add Text</button>
    <input type="file" id="imageUploader" accept="image/*" style="display:none" onchange="addImage(event)" />
    <button onclick="document.getElementById('imageUploader').click()">Add Image</button>
    <button onclick="addTemplate()">Add Template</button>
  </div>

  <!-- ✅ Editor Area -->
  <div id="editor" onclick="setCurrentEditable(event)">
    <div class="editable" contenteditable="true">Start typing here...</div>
  </div>

  <script>
    let currentEditable = null;

    function setCurrentEditable(event) {
      if (event.target.classList.contains('editable')) {
        currentEditable = event.target;
      }
    }

    function addTextBox() {
      const newBox = document.createElement('div');
      newBox.className = 'editable';
      newBox.contentEditable = true;
      newBox.textContent = 'New Text';
      document.getElementById('editor').appendChild(newBox);
      newBox.focus();
      currentEditable = newBox;
    }

    function addImage(event) {
      const file = event.target.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = function(e) {
        const wrapper = document.createElement('div');
        wrapper.className = 'uploaded-image';

        const controls = document.createElement('div');
        controls.className = 'img-controls';

        const img = document.createElement('img');
        img.src = e.target.result;

        const removeBtn = document.createElement('button');
        removeBtn.innerText = 'Delete';
        removeBtn.onclick = () => wrapper.remove();

        const editBtn = document.createElement('button');
        editBtn.innerText = 'Resize';
        editBtn.onclick = () => {
          const newWidth = prompt("Enter new width in px:", img.width);
          if (newWidth) img.style.width = newWidth + 'px';
        };

        const bgBtn = document.createElement('button');
        bgBtn.innerText = 'Remove BG';
        bgBtn.onclick = () => img.style.backgroundColor = 'transparent'; // You can integrate Remove.bg API here

        controls.appendChild(removeBtn);
        controls.appendChild(editBtn);
        controls.appendChild(bgBtn);

        wrapper.appendChild(controls);
        wrapper.appendChild(img);
        document.getElementById('editor').appendChild(wrapper);
      };
      reader.readAsDataURL(file);
    }

    document.getElementById('fontFamily').addEventListener('change', function() {
      if (currentEditable) currentEditable.style.fontFamily = this.value;
    });

    document.getElementById('fontSize').addEventListener('change', function() {
      if (currentEditable) currentEditable.style.fontSize = this.value;
    });

    document.getElementById('textColor').addEventListener('input', function() {
      if (currentEditable) currentEditable.style.color = this.value;
    });

    document.getElementById('bgColor').addEventListener('input', function() {
      document.getElementById('editor').style.backgroundColor = this.value;
    });

    function addTemplate() {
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
    }
  </script>
</body>
</html>
