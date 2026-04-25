function loadStudents() {
    let sem = document.getElementById('semester').value;
    let course = document.getElementById('course').value;

    fetch(api/grades.php?action=students&semester_id=${sem}&course_id=${course})
    .then(res => res.json())
    .then(data => {

        let html = "";

        data.forEach(s => {
            html += 
            <tr>
                <td>${s.name}</td>
                <td>
                    <input type="number" value="${s.grade ?? ''}" data-id="${s.id}">
                </td>
            </tr>;
        });

        document.getElementById('table').innerHTML = html;
    });
}

function saveGrades() {

    let sem = document.getElementById('semester').value;
    let course = document.getElementById('course').value;

    let grades = [];

    document.querySelectorAll('#table input').forEach(input => {
        grades.push({
            student_id: input.dataset.id,
            grade: input.value
        });
    });

    fetch('api/grades.php?action=save', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({semester_id: sem, course_id: course, grades: grades})
    })
    .then(res => res.json())
    .then(() => alert("Saved"));
}