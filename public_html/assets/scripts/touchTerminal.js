

// first get the elements we need
var touchScreen = document.getElementById('touch-screen');  //edit me
var touchPrompt = document.getElementById('touch-prompt');
var touchBox = document.getElementById('touch-entry');

// make the names of the folders Ill actually be using each one will
// be a list of the folders and pretend items inside it
var touchFolders = {
  "/home": ["documents", "music", "moveme.txt"],
  "/home/documents": ["file.txt", "notes.docx", "2024_taxes"],
  "/home/music": ["song.mp3", "playlists"],
};
// Wherever you want the user to be goes here
var touchWhere = "/home";

// Choose the commands you want the user to do, in order, along with the hints here
var touchSteps = [
  { command: "touch newfile.txt", hint: "the 'touch' command creates a new file (you are creating 'newfile.txt')"},
  { command: "ls", hint: "the 'ls' command lists what is in this folder" },
  { command: "cp newfile.txt documents", hint: "the 'cp' command copies a file to the specified folder (you are copying 'newfile.txt' to 'documents')" },
  { command: "mv moveme.txt documents", hint: "the 'mv' command moves a file to the specified folder (you are moving 'moveme.txt' to 'documents')" },
  { command: "cd documents", hint: "the 'cd' command changes the current directory (you are moving into 'documents')" },
  { command: "ls", hint: "the 'ls' command lists what is in this folder" }
];

var touchStep = 0;

// functions to handle printing and prompting the user
function touchPrint(text) {
  touchScreen.innerHTML += text + "<br>";
}

function touchPromptUser() {
  touchPrompt.innerHTML = touchWhere + " $ ";
}

function touchRunCommand(command) {
  if (command === "ls") {
    return touchFolders[touchWhere].join("\n");
  }
  if (command === "cd documents") {
    touchWhere = "/home/documents";
    return "";
  }
  if (command == "cp newfile.txt documents") {
    if (!touchFolders["/home/documents"].includes("newfile.txt")) {
      touchFolders["/home/documents"].push("newfile.txt");
    }
    return "";
  }
  if (command == "mv moveme.txt documents") {
    if (!touchFolders["/home/documents"].includes("moveme.txt")) {
      touchFolders["/home/documents"].push("moveme.txt");
    }
    var index = touchFolders[touchWhere].indexOf("moveme.txt");
    if (index > -1) {
      touchFolders[touchWhere].splice(index, 1);
    }
    return "";
  }
  if (command == "touch newfile.txt") {
    if (!touchFolders[touchWhere].includes("newfile.txt")) {
      touchFolders[touchWhere].push("newfile.txt");
    }
    return "";
  }

  return "";
}

// handle form submission (presses enter)
                      //edit me \/
document.getElementById('touch-form').addEventListener('submit', function(event) {
  event.preventDefault();
  var typed = touchBox.value.trim();
  touchBox.value = '';

  touchPrint(touchWhere + " $ " + typed);
  // is this the command i want?


  if (typed === touchSteps[touchStep].command) {
    var output = touchRunCommand(typed);
    if (output !== "") {
      touchPrint(output);
    }
    touchStep++;
  } else {
    touchPrint("Incorrect command. Hint: " + touchSteps[touchStep].hint);
  }
  if (touchStep >= touchSteps.length) {
    touchPrint("Lesson complete!");
    touchBox.disabled = true;
    touchPrompt.innerHTML = "";
    touchBox.style.display = "none";
  } else {
    touchPromptUser();
  }
});

//start the actual thing
touchPromptUser();
touchPrint("hint: " + touchSteps[0].hint);


