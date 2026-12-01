

// first get the elements we need
var screen = document.getElementById('sftp-screen');  //edit me
var prompt = document.getElementById('sftp-prompt');
var box = document.getElementById('sftp-entry');

// Wherever you want the user to be goes here
var where = "user@localhost";

// Choose the commands you want the user to do, in order, along with the hints here
var steps = [
  { command: "sftp", hint: "the 'sftp user@banjo.rit.edu' command connects you to RIT's 'banjo' server"},
  { command: "sftp", hint: "the 'sftp user@banjo.rit.edu' command connects you to RIT's 'banjo' server" },
  { command: "ls", hint: "the 'ls' command shows the contents of the current REMOTE directory" },
  { command: "lls", hint: "the 'lls' command lists the contents of the current LOCAL directory" },
  { command: "get remote-file.txt", hint: "the 'get file.txt' command downloads a file from the remote server with the same name" },
  { command: "put local-file.txt new-remote-file.txt", hint: "the 'put file.txt new-file.txt' command uploads a local file to the remote server with a new name" },
  { command: "ls", hint: "the 'ls' command shows the contents of the current REMOTE directory" },
  { command: "lls", hint: "the 'lls' command lists the contents of the current LOCAL directory" },
  { command: "exit", hint: "the 'exit' command closes the current SFTP session" }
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
  else if (step > 1) {
    prompt.innerHTML = "sftp>";
  } else {
    prompt.innerHTML = where + " $ ";
  }
}

function runCommand(command) {

  if (command.startsWith("sftp ")) {
    var parts = command.split(" ");
    if (parts.length === 2 && parts[1].includes("@banjo.rit.edu")) {
      var username = parts[1].split("@")[0];
      if (username.length <= 8) {
        where = "banjo.rit.edu(" + username + ")";
        box.style.color = "#0e0e0e";
        return "";
      } else {
        return "Invalid SFTP command. Username must be 8 characters or less. Hint: " + steps[step].hint;
      }
    } else {
      return "Invalid SFTP command. Hint: " + steps[step].hint;
    }
  }
  if (command === "lls") {
    if (step < 4) {
      return "local-file.txt  file2.txt  file3.txt";
    } else {
      return "local-file.txt remote-file.txt  file2.txt  file3.txt";
    }
  }

  if (command === "ls") {
    if (step < 4) {
      return "remote-file.txt";
    } else {
      return "new-remote-file.txt remote-file.txt";
    }
  }

  if (command === "get remote-file.txt") {
    return "Downloaded remote-file.txt to local directory";
  }
  if (command === "put local-file.txt new-remote-file.txt") {
    return "Uploaded local-file.txt to remote server as new-remote-file.txt";
  }
  
  if (command === "exit") {
    where = "user@localhost";
    return "Disconnected from SFTP session";
  }

  return "";
}

function checkCommand(command) {
  if (steps[step].command === "sftp" && command.startsWith("sftp ") && command.includes("@banjo.rit.edu")) {
    var username = command.split(" ")[1].split("@")[0];
    return username.length <= 8;  
  }
  return command === steps[step].command;
}


// handle form submission (presses enter)
                      //edit me \/
document.getElementById('sftp-form').addEventListener('submit', function(event) {
  event.preventDefault();
  var typed = box.value.trim();
  box.value = '';
  if (step < 1) {  //these are for the password entry not checking chars
    print(where + " $ " + typed);
  }
  if (step > 1) {
    print("sftp> " + typed);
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


