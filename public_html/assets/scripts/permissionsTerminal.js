

// first get the elements we need
var screen = document.getElementById('perms-screen');  //edit me
var prompt = document.getElementById('perms-prompt');
var box = document.getElementById('perms-entry');

// make the names of the folders Ill actually be using each one will
// be a list of the folders and pretend items inside it
// Wherever you want the user to be goes here
var where = "/home/documents";

// Choose the commands you want the user to do, in order, along with the hints here
var steps = [
  { command: "ls -la", hint: "the 'ls -la' command lists what is in this folder and the permissions attatched" },
  { command: "chmod 755 my-script.sh", hint: "the 'chmod' command changes the permissions of a file (use code 755)" },
  { command: "chmod +w my-file.txt", hint: "the 'chmod +w' command adds write permission to the file" },
  { command: "ls -la", hint: "the 'ls -la' command lists what is in this folder and the permissions attatched" }
];

var step = 0;

// functions to handle printing and prompting the user
function print(text) {

  screen.innerHTML += text + "<br>";
}

function promptUser() {
  prompt.innerHTML = where + " $ ";
}

function runCommand(command) {
  if (command === "ls -la") {
    // make it so the permissions actually change from start to finish, adding write adds write and 755 changes it.
    if (step === 0) {
      return "-r--r--r-- 1 user group 1024 Nov 10 12:00 my-script.sh<br>-r-xr-xr-- 1 user group 1024 Nov 10 12:00 my-file.txt";
    } else {
      return "-rwxr-xr-- 1 user group 1024 Nov 10 12:00 my-script.sh<br>-rwxrwxr-- 1 user group 1024 Nov 10 12:00 my-file.txt";
    }
  }
  if (command === "chmod 755 my-script.sh") {
    return "";
  }
  if (command === "chmod +w my-file.txt") {
    return "";
  }
  return "";
}

// handle form submission (presses enter)
                      //edit me \/
document.getElementById('perms-form').addEventListener('submit', function(event) {
  event.preventDefault();
  var typed = box.value.trim();
  box.value = '';

  print(where + " $ " + typed);
  // is this the command i want?


  if (typed === steps[step].command) {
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
});

//start the actual thing
promptUser();
print("hint: " +steps[0].hint);


