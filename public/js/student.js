fetch('/lab3_basic/api/gpa.php')
.then(res => res.json())
.then(data => {

    console.log("DATA:", data);

    let html = "<h2>GPA History</h2><ul>";

    data.forEach(s => {
        html +=  `<li>${s.semester} : ${s.gpa}</li> `;
    });

    html += "</ul>";

    document.getElementById('result').innerHTML = html;
})
.catch(err => {
    console.error(err);
    document.getElementById('result').innerHTML = "Error";
    let labels = data.map(d => d.semester);
let values = data.map(d => d.gpa);

new Chart(document.getElementById('chart'), {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'GPA',
            data: values
        }]
    }
});
});