Option Explicit

Dim shell, fileSystem, projectDirectory, command
Set shell = CreateObject("WScript.Shell")
Set fileSystem = CreateObject("Scripting.FileSystemObject")

projectDirectory = fileSystem.GetParentFolderName(WScript.ScriptFullName)
command = """" & projectDirectory & "\start-mhpts.bat"""

' Run hidden. Errors are displayed by the batch launcher in a message box.
shell.Run command, 0, False
