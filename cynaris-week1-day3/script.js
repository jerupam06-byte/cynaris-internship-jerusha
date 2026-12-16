const students = [
  { name: "Student 1", course: "MCA", marks: 85 },
  { name: "Student 2", course: "BCA", marks: 72 },
  { name: "Student 3", course: "MCA", marks: 92 },
  { name: "Student 4", course: "BCA", marks: 78 },
  { name: "Student 5", course: "MCA", marks: 88 },
];

let showTopStudents = false;

// Array destructuring
const [firstStudent, secondStudent] = students;

document.getElementById("studentSummary").textContent =
  `Total students: ${students.length}`;

// Create student cards using arrow functions,
// object destructuring and template literals
const createStudentCard = ({ name, course, marks }) => {
  return `
        <div class="student">
            <h3>${name}</h3>
            <p>Course: ${course}</p>
            <p>Marks: ${marks}</p>
        </div>
    `;
};

// Display students using map()
const displayStudents = (studentList) => {
  const studentListElement = document.getElementById("studentList");

  if (studentList.length === 0) {
    studentListElement.textContent = "No students found.";
    return;
  }

  studentListElement.innerHTML = studentList.map(createStudentCard).join("");
};

// Calculate average marks using reduce()
const calculateAverage = (studentList) => {
  if (studentList.length === 0) {
    return "0.00";
  }

  const totalMarks = studentList.reduce((total, { marks }) => total + marks, 0);

  return (totalMarks / studentList.length).toFixed(2);
};

// Search and filter students using filter()
const getFilteredStudents = () => {
  const searchText = document.getElementById("searchInput").value.toLowerCase();

  return students.filter(({ name, marks }) => {
    const matchesName = name.toLowerCase().includes(searchText);
    const matchesMarks = !showTopStudents || marks > 80;

    return matchesName && matchesMarks;
  });
};

// Update the dashboard
const updateDashboard = () => {
  const filteredStudents = getFilteredStudents();

  displayStudents(filteredStudents);

  document.getElementById("averageMarks").textContent =
    `Average Marks: ${calculateAverage(filteredStudents)}`;
};

// Search event listener
document
  .getElementById("searchInput")
  .addEventListener("input", updateDashboard);

// Filter button event listener
const filterButton = document.getElementById("filterButton");

filterButton.addEventListener("click", () => {
  showTopStudents = !showTopStudents;

  filterButton.textContent = showTopStudents
    ? "Show All Students"
    : "Show Students Above 80 Marks";

  updateDashboard();
});

// Initial display
updateDashboard();
