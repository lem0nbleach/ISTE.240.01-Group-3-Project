

// first get the elements we need
var screen = document.getElementById('ssh-screen');  //edit me
var prompt = document.getElementById('ssh-prompt');
var box = document.getElementById('ssh-entry');

// make the names of the folders Ill actually be using each one will
// Wherever you want the user to be goes here
var where = "user@localhost";

// Choose the commands you want the user to do, in order, along with the hints here
var steps = [
  { command: "ssh", hint: "the 'ssh user@banjo.rit.edu' command connects you to RIT's 'banjo' server"},
  { command: "ssh", hint: "the 'ssh user@banjo.rit.edu' command connects you to RIT's 'banjo' server" },
  { command: "ls", hint: "the 'ls' command lists the contents of the current directory" },
  { command: "exit", hint: "the 'exit' command closes the current SSH session" }
];

var step = 0;

// functions to handle printing and prompting the user
function print(text) {
  screen.innerHTML += text + "<br>";
}

function promptUser() {
  if (step === 1) {
    prompt.innerHTML = "(" + where.split("(")[1].split(")")[0] + "@banjo.rit.edu" + ") Password: ";
  }
  else {
    prompt.innerHTML = where + " $ ";
  }
}

function runCommand(command) {
  // for the ssh command parse it so the comnmand has to be 'ssh <any userame less than 8 chars>@banjo.rit.edu'
  if (command.startsWith("ssh ")) {
    var parts = command.split(" ");
    if (parts.length === 2 && parts[1].includes("@banjo.rit.edu")) {
      var username = parts[1].split("@")[0];
      if (username.length <= 8) {
        where = "banjo.rit.edu(" + username + ")";
        box.style.color = "#0e0e0e";
        return "";
      } else {
        return "Invalid SSH command. Username must be 8 characters or less. Hint: " + steps[step].hint;
      }
    } else {
      return "Invalid SSH command. Hint: " + steps[step].hint;
    }
  }
  if (command === "ls") {
    return "file1.txt  file2.txt  file3.txt";
  }
  if (command === "exit") {
    where = "user@localhost";
    return "Disconnected from SSH session";
  }

  return "";
}

function checkCommand(command) {
  if (steps[step].command === "ssh" && command.startsWith("ssh ") && command.includes("@banjo.rit.edu")) {
    var username = command.split(" ")[1].split("@")[0];
    return username.length <= 8;  
  }
  return command === steps[step].command;
}


// handle form submission (presses enter)
                      //edit me \/
document.getElementById('ssh-form').addEventListener('submit', function(event) {
  event.preventDefault();
  var typed = box.value.trim();
  box.value = '';
  if (step !== 1) {  //these are for the password entry not checking chars
    print(where + " $ " + typed);
  }
  if (step === 1) {
    print("Connection successful");
    step++;
    box.style.color = "#69CC4D";
    promptUser();
  } else {
    if (checkCommand(typed)) {
      var output = runCommand(typed);
      if (output !== "") {
        print(output);
      }
      step++;
    } else {
      print("Incorrect command. Hint: " + steps[step].hint);
    }
    if (step >= steps.length) {
      print("Lesson complete!");
      box.disabled = true;
      prompt.innerHTML = "";
      box.style.display = "none";
    } else {
      promptUser();
    }
  }
});

//start the actual thing
promptUser();


