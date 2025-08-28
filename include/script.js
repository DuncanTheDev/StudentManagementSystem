const sidebar = document.querySelector(".sidebar");
const sideBarToggleBtn = document.querySelector(".sidebar-toggle");

sideBarToggleBtn.addEventListener("click", () => {
  sidebar.classList.toggle("collapsed");
});

function showTab(tabName, buttonElement) {
  const tabs = document.querySelectorAll(".tab-content");
  const buttons = document.querySelectorAll(".tab-navigation .btn");

  // Show/hide tabs
  tabs.forEach((tab) => {
    tab.style.display = tab.id === tabName ? "block" : "none";
  });

  // Remove active from all buttons
  buttons.forEach((btn) => btn.classList.remove("active"));

  // Add active to clicked button
  if (buttonElement) {
    buttonElement.classList.add("active");
  }
}

function filterTable(inputId, tableSelector) {
  const input = document.getElementById(inputId);
  const filter = input.value.toLowerCase();
  const rows = document.querySelectorAll(`${tableSelector} tbody tr`);

  rows.forEach((row) => {
    const text = row.textContent.toLowerCase();
    row.style.display = text.includes(filter) ? "" : "none";
  });
}

// Show student tab on page load
document.addEventListener("DOMContentLoaded", () => {
  const activeTabInput = document.getElementById("activeTab");
  const activeTab = activeTabInput ? activeTabInput.value : "defaultTabName";

  const targetButton = document.querySelector(
    `.tab-navigation .btn[onclick*="${activeTab}"]`
  );

  if (targetButton) {
    showTab(activeTab, targetButton);
  } else {
    // fallback if no matching button found
    showTab("defaultTabName");
  }

  // Student search
  const studentInput = document.getElementById("studentSearch");
  if (studentInput) {
    studentInput.addEventListener("input", () => {
      filterTable("studentSearch", ".student-table .table");
    });
  }

  // Teacher search
  const teacherInput = document.getElementById("teacherSearch");
  if (teacherInput) {
    teacherInput.addEventListener("input", () => {
      filterTable("teacherSearch", ".teacher-table .table");
    });
  }

  // Admin search
  const adminInput = document.getElementById("adminSearch");
  if (adminInput) {
    adminInput.addEventListener("input", () => {
      filterTable("adminSearch", ".admin-table .table");
    });
  }

  //Course search
  const courseInput = document.getElementById("courseSearch");
  if (courseInput) {
    courseInput.addEventListener("input", () => {
      filterTable("courseSearch", ".course-table .table");
    });
  }

  //teacher search
  const assignInput = document.getElementById("assignSearch");
  if (assignInput) {
    assignInput.addEventListener("input", () => {
      filterTable("assignSearch", ".assign-table .table");
    });
  }

  //enrollCourse search
  const enrollCourseInput = document.getElementById("enrollCourseSearch");
  if (enrollCourseInput) {
    enrollCourseInput.addEventListener("input", () => {
      filterTable("enrollCourseSearch", ".enrollCourse-table .table");
    });
  }

  //enrollSubject search
  const enrollSubjectInput = document.getElementById("enrollSubjectSearch");
  if (enrollSubjectInput) {
    enrollSubjectInput.addEventListener("input", () => {
      filterTable("enrollSubjectSearch", ".enrollSubject-table .table");
    });
  }

  //subject search
  const subjectInput = document.getElementById("subjectSearch");
  if (subjectInput) {
    subjectInput.addEventListener("input", () => {
      filterTable("subjectSearch", ".subject-table .table");
    });
  }

  //assignTeacher search
  const assignTeacherInput = document.getElementById("assignTeacherSearch");
  if (assignTeacherInput) {
    assignTeacherInput.addEventListener("input", () => {
      filterTable("assignTeacherSearch", ".assignTeacher-table .table");
    });
  }

  //mySubject search
  const mySubjectInput = document.getElementById("mySubjectSearch");
  if (mySubjectInput) {
    mySubjectInput.addEventListener("input", () => {
      filterTable("mySubjectSearch", ".mySubject-table .table");
    });
  }

  //student list search
  const studentListInput = document.getElementById("studentListSearch");
  if (studentListInput) {
    studentListInput.addEventListener("input", () => {
      filterTable("studentListSearch", ".studentList-table .table");
    });
  }

  //teacher grade search
  const gradeSearchInput = document.getElementById("gradeSearch");
  if (gradeSearchInput) {
    gradeSearchInput.addEventListener("input", () => {
      filterTable("gradeSearch", ".grade-table .table");
    });
  }

  //student subject search
  const studentSubjectInput = document.getElementById("studentSubjectSearch");
  if (studentSubjectInput) {
    studentSubjectInput.addEventListener("input", () => {
      filterTable("studentSubjectSearch", ".studentSubject-table .table");
    });
  }
});

// popup form
function openForm(action, type) {
  const popup = document.getElementById("popupForm");
  const title = document.getElementById("formTitle");
  const formAction = document.getElementById("formAction");
  const formRole = document.getElementById("formRole");
  const active = document.getElementById("activeTab");

  //get form groups
  const studentID = document.getElementById("studentID");
  const teacherID = document.getElementById("teacherID");
  const adminID = document.getElementById("adminID");
  const fullName = document.getElementById("fullName");
  const email = document.getElementById("email");
  const password = document.getElementById("password");
  const retype = document.getElementById("retype");
  const newPassword = document.getElementById("newpassword");
  const newRetype = document.getElementById("newretype");
  const role = document.getElementById("role");
  const courseCode = document.getElementById("courseCode");
  const courseName = document.getElementById("courseName");
  const teacherName = document.getElementById("teacherName");
  const studentName = document.getElementById("studentName");
  const id = document.getElementById("id");
  const subjectName = document.getElementById("subjectName");
  const subjectCode = document.getElementById("subjectCode");
  const grade = document.getElementById("grade");

  popup.classList.remove("hidden");
  document.querySelector("#popupForm form").reset();
  formAction.value = action;
  formRole.value = type;
  active.value = type;

  [
    studentID,
    teacherID,
    adminID,
    fullName,
    email,
    password,
    retype,
    newPassword,
    newRetype,
    role,
    courseCode,
    courseName,
    teacherName,
    studentName,
    id,
    subjectName,
    subjectCode,
    grade,
  ].forEach((group) => {
    if (group) group.style.display = "none";
  });

  if (type === "student") {
    if (action === "add") {
      title.textContent = "Add Student";
      studentID.style.display = "block";
      fullName.style.display = "block";
      email.style.display = "block";
      password.style.display = "block";
      retype.style.display = "block";
    } else if (action === "edit") {
      title.textContent = "Reset Password";
      studentID.style.display = "block";
      newPassword.style.display = "block";
      newRetype.style.display = "block";
    } else if (action === "delete") {
      title.textContent = "Delete Student";
      studentID.style.display = "block";
    }
  } else if (type === "teacher") {
    if (action === "add") {
      title.textContent = "Add Teacher";
      teacherID.style.display = "block";
      fullName.style.display = "block";
      email.style.display = "block";
      password.style.display = "block";
      retype.style.display = "block";
    } else if (action === "edit") {
      title.textContent = "Reset Password";
      teacherID.style.display = "block";
      newPassword.style.display = "block";
      newRetype.style.display = "block";
    } else if (action === "delete") {
      title.textContent = "Delete Teacher";
      teacherID.style.display = "block";
    }
  } else if (type === "admin") {
    if (action === "add") {
      title.textContent = "Add Admin";
      adminID.style.display = "block";
      fullName.style.display = "block";
      email.style.display = "block";
      password.style.display = "block";
      retype.style.display = "block";
    } else if (action === "edit") {
      title.textContent = "Reset Password";
      adminID.style.display = "block";
      newPassword.style.display = "block";
      newRetype.style.display = "block";
    } else if (action === "delete") {
      title.textContent = "Delete Admin";
      adminID.style.display = "block";
    }
  } else if (type === "course") {
    if (action === "addCourse") {
      title.textContent = "Add Course";
      courseCode.style.display = "block";
      courseName.style.display = "block";
    } else if (action === "editCourse") {
      title.textContent = "Edit Course";
      courseCode.style.display = "block";
      courseName.style.display = "block";
    } else if (action === "deleteCourse") {
      title.textContent = "Delete Course";
      courseCode.style.display = "block";
    }
  } else if (type === "assign") {
    if (action === "addAssign") {
      title.textContent = "Assign Course";
      courseName.style.display = "block";
      teacherName.style.display = "block";
    } else if (action === "editAssign") {
      title.textContent = "Edit Course";
      id.style.display = "block";
      courseName.style.display = "block";
      teacherName.style.display = "block";
    } else if (action === "deleteAssign") {
      title.textContent = "Delete Course";
      id.style.display = "block";
    }
  } else if (type === "subject") {
    if (action === "addSubject") {
      title.textContent = "Add Subject";
      subjectCode.style.display = "block";
      subjectName.style.display = "block";
      courseName.style.display = "block";
    } else if (action === "editSubject") {
      title.textContent = "Edit Subject";
      subjectCode.style.display = "block";
      subjectName.style.display = "block";
      courseName.style.display = "block";
    } else if (action === "deleteSubject") {
      title.textContent = "Delete Course";
      subjectCode.style.display = "block";
    }
  } else if (type === "assignTeacher") {
    if (action === "addAssignTeacher") {
      title.textContent = "Assign Subject";
      subjectName.style.display = "block";
      teacherName.style.display = "block";
    } else if (action === "editAssignTeacher") {
      title.textContent = "Edit Subject";
      id.style.display = "block";
      subjectName.style.display = "block";
      teacherName.style.display = "block";
    } else if (action === "deleteAssignTeacher") {
      title.textContent = "Delete Course";
      id.style.display = "block";
    }
  } else if (type === "enrollCourse") {
    if (action === "enrollCourse") {
      title.textContent = "New Enrollment";
      studentName.style.display = "block";
      courseName.style.display = "block";
    } else if (action === "editEnrollCourse") {
      title.textContent = "Edit Enrollment";
      id.style.display = "block";
      studentName.style.display = "block";
      courseName.style.display = "block";
    } else if (action === "deleteEnrollCourse") {
      title.textContent = "Delete Enrollment";
      id.style.display = "block";
    }
  } else if (type === "enrollSubject") {
    if (action === "enrollSubject") {
      title.textContent = "New Enrollment";
      studentName.style.display = "block";
      subjectName.style.display = "block";
    } else if (action === "editEnrollSubject") {
      title.textContent = "Edit Enrollment";
      id.style.display = "block";
      studentName.style.display = "block";
      subjectName.style.display = "block";
    } else if (action === "deleteEnrollSubject") {
      title.textContent = "Delete Enrollment";
      id.style.display = "block";
    }
  } else if (type === "grades") {
    if (action === "enterGrade") {
      title.textContent = "Enter Grade";
      studentName.style.display = "block";
      subjectName.style.display = "block";
      grade.style.display = "block";
    } else if (action === "editGrade") {
      title.textContent = "Edit Grade";
      studentName.style.display = "block";
      subjectName.style.display = "block";
      grade.style.display = "block";
    } else if (action === "deleteGrade") {
      title.textContent = "Delete Grade";
      studentName.style.display = "block";
      subjectName.style.display = "block";
    }
  }
}

//close form
function closeForm() {
  document.getElementById("popupForm").classList.add("hidden");
}
