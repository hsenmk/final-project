const taskInput = document.getElementById("task-input");
const addBtn = document.getElementById("add-task");
const taskList = document.getElementById("task-list");
const toggleBtn = document.getElementById("toggle-mode");

addBtn.addEventListener("click", function () {
  const text = taskInput.value.trim();
  if (text === "") {
    alert("Please enter a task");
    return;
  }
  createTask(text);
  taskInput.value = "";
});

toggleBtn.addEventListener("click", function () {
  document.body.classList.toggle("dark");
  toggleBtn.textContent = document.body.classList.contains("dark")
    ? "Light Mode"
    : "Dark Mode";
});

function createTask(text) {
  const li = document.createElement("li");


  li.innerHTML = `
  <span>${text}</span>
  <div class="button-group">
    <button class="done-btn">Complete</button>
    <button class="edit-btn">Edit</button>
    <button class="delete-btn">Delete</button>
  </div>
`;


  li.querySelector(".done-btn").onclick = function () {
    li.querySelector("span").classList.toggle("completed");
  };

  li.querySelector(".edit-btn").onclick = function () {
    const currentText = li.querySelector("span").textContent;
    li.innerHTML = `
      <input type="text" value="${currentText}" class="edit-input" />
      <button class="save-btn">Save</button>
      <button class="cancel-btn">Cancel</button>
    `;

    const input = li.querySelector(".edit-input");

    li.querySelector(".save-btn").onclick = function () {
      if (input.value.trim() !== "") {
        createTask(input.value.trim());
        li.remove();
      }
    };

    li.querySelector(".cancel-btn").onclick = function () {
      createTask(currentText);
      li.remove();
    };
  };

  li.querySelector(".delete-btn").onclick = function () {
    li.remove();
  };

  taskList.append(li);
}
