Set WshShell = CreateObject("WScript.Shell")
Set FSO = CreateObject("Scripting.FileSystemObject")
scriptDir = FSO.GetParentFolderName(WScript.ScriptFullName)

' 1. Detectar PHP (argumento, PATH o carpetas comunes de Laragon)
phpBin = "php"
If WScript.Arguments.Count > 0 Then
    phpBin = WScript.Arguments(0)
Else
    hasPhp = WshShell.Run("cmd /c where php >nul 2>&1", 0, True)
    If hasPhp <> 0 Then
        laragonPaths = Array("C:\laragon\bin\php", "D:\laragon\bin\php", "D:\Programacion\laragon\bin\php")
        For Each base In laragonPaths
            If FSO.FolderExists(base) Then
                For Each subFolder In FSO.GetFolder(base).SubFolders
                    candidate = subFolder.Path & "\php.exe"
                    If FSO.FileExists(candidate) Then
                        phpBin = candidate
                        Exit For
                    End If
                Next
            End If
        Next
    End If
End If

' 2. Iniciar servidor PHP local en segundo plano si el puerto 8799 no esta activo
checkCmd = "cmd /c netstat -ano | findstr ""127.0.0.1:8799"" | findstr ""LISTENING"" >nul"
isRunning = WshShell.Run(checkCmd, 0, True)

If isRunning <> 0 Then
    srvCmd = """" & phpBin & """ -S 127.0.0.1:8799 -t """ & scriptDir & """"
    WshShell.Run srvCmd, 0, False
    WScript.Sleep 650
End If

' 3. Abrir como App de Escritorio independiente (sin barra de direcciones ni pestañas)
If WScript.Arguments.Count = 0 Then
    appUrl = "http://127.0.0.1:8799"
    edge1 = "C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe"
    edge2 = "C:\Program Files\Microsoft\Edge\Application\msedge.exe"
    chrome1 = "C:\Program Files\Google\Chrome\Application\chrome.exe"
    brave1 = "C:\Program Files\BraveSoftware\Brave-Browser\Application\brave.exe"

    appExe = ""
    If FSO.FileExists(edge1) Then
        appExe = edge1
    ElseIf FSO.FileExists(edge2) Then
        appExe = edge2
    ElseIf FSO.FileExists(chrome1) Then
        appExe = chrome1
    ElseIf FSO.FileExists(brave1) Then
        appExe = brave1
    End If

    If appExe <> "" Then
        WshShell.Run """" & appExe & """ --app=" & appUrl & " --window-size=1260,820", 1, False
    Else
        WshShell.Run "cmd /c start """" """ & appUrl & """", 0, False
    End If
End If
