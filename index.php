function checkResult(){

    let name = document.getElementById("name").value;
    let matric = document.getElementById("matric").value;
    let department = document.getElementById("department").value;
    let score = document.getElementById("score").value;

    let grade;

    if(score >= 70){
        grade = "A";
    }
    else if(score >= 60){
        grade = "B";
    }
    else if(score >= 50){
        grade = "C";
    }
    else if(score >= 45){
        grade = "D";
    }
    else if(score >= 40){
        grade = "E";
    }
    else{
        grade = "F";
    }

    let status = (score >= 40) ? "PASS" : "FAIL";

    document.getElementById("result").innerHTML = `
        <h3>Student Result</h3>

        <p><strong>Name:</strong> ${name}</p>

        <p><strong>Matric Number:</strong> ${matric}</p>

        <p><strong>Department:</strong> ${department}</p>

        <p><strong>Score:</strong> ${score}</p>

        <p><strong>Grade:</strong> ${grade}</p>

        <p><strong>Status:</strong> ${status}</p>
    `;
}