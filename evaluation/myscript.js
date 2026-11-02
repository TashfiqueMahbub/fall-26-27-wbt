function add(a, b) {
    return a + b;
}

function sum() {
    let x = 10;
    let y = 20;
    let sum = add(x, y);
    document.getElementById("result").innerHTML = "Result: " + sum;
    if (sum > 100) {
        alert("Big number");
    }
    console.log("Result:", sum);
}