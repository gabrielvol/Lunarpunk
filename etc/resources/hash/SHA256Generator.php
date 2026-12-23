<?php /* Run locally: * 1. Ensure PHP is installed and available on your PATH. * 2. Double-click start_sha256.bat in this folder. * 3. Open http://127.0.0.1:57391/SHA256Generator.php in your browser. * Keep the console window open while using the generator. * Press Ctrl+C in that window to stop the server. */ ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>SHA-256 Hash</title><style>body,html{background-color:#222}label{display:none}input{background-color:#333;border:2px solid #666;color:#888;display:block;height:46px;letter-spacing:.1em;margin-bottom:6px;padding-left:10px;width:90vw}h1,input{font-size:1rem}h1{color:#ddd;margin-bottom:10px}p{border:solid #aaa;border-radius:12px 12px 0 0;border-width:2px 2px 0;color:#ccc;margin-bottom:4px;padding:3px 8px}p span{display:block;font-size:13px}button{background-color:#333;border:2px solid #aaa;border-radius:4px;color:#ccc;padding:12px 80px 12px 14px;transition:all .4s ease}button:disabled{cursor:not-allowed;opacity:.5}button.success{background-color:#28a745;border:2px solid #19792f}button+p{margin-top:10px}</style><script>let resultVersion=0;const copyFeedbackTimers=new Map();function resetCopyButton(button){clearTimeout(copyFeedbackTimers.get(button));copyFeedbackTimers.delete(button);button.classList.remove('success');button.textContent='Copy Text';}function clearResults(){resultVersion++;document.querySelectorAll('#fullHash, [id^="croppedHash"]').forEach(result=>{result.textContent='';});document.querySelectorAll('[id^="copyButton"]').forEach(button=>{resetCopyButton(button);button.disabled=true;});}async function copyHash(resultId,buttonId){const text=document.getElementById(resultId).textContent;const button=document.getElementById(buttonId);if(!text||button.disabled)return;const version=resultVersion;resetCopyButton(button);button.disabled=true;try{await navigator.clipboard.writeText(text);if(version!==resultVersion)return;button.textContent='Copied!';button.classList.add('success');copyFeedbackTimers.set(button,setTimeout(()=>resetCopyButton(button),1000));}catch(error){if(version!==resultVersion)return;button.textContent='Copy failed - try again';}finally{if(version===resultVersion)button.disabled=false;}}async function encodeToSHA256(){clearResults();const version=resultVersion;const input=document.getElementById('inputString').value;const encoder=new TextEncoder();const data=encoder.encode(input);const hashBuffer=await crypto.subtle.digest('SHA-256',data);if(version!==resultVersion)return;const hashArray=Array.from(new Uint8Array(hashBuffer));const hashHex=hashArray.map(b=>b.toString(16).padStart(2,'0')).join('');document.getElementById('fullHash').textContent=hashHex;document.getElementById('croppedHash40').textContent=hashHex.substring(0,40);document.getElementById('croppedHash30').textContent=hashHex.substring(0,30);document.getElementById('croppedHash28').textContent=hashHex.substring(0,28);document.getElementById('croppedHash23').textContent=hashHex.substring(0,23);document.getElementById('croppedHash20').textContent=hashHex.substring(0,20);document.getElementById('croppedHash18').textContent=hashHex.substring(0,18);document.getElementById('croppedHash13').textContent=hashHex.substring(0,13);document.querySelectorAll('[id^="copyButton"]').forEach(button=>{button.disabled=false;});}window.onload=function(){document.getElementById("inputString").focus();};</script></head>
<body>
    <h1>SHA-256 Hash</h1>
    <form onsubmit="event.preventDefault(); encodeToSHA256();">
        <label for="inputString">Enter string:</label>
        <input type="text" id="inputString" oninput="clearResults()" required>
        <button type="submit" id="buttonEnconde">Encode</button>
    </form>

    <p><strong>SHA-256 (83e e84)</strong><span id="fullHash"></span></p>
    <button id="copyButtonFull" disabled onclick="copyHash('fullHash', this.id)">Copy Text</button>
    
    <p><strong>Hash 40 (82c llueve8)</strong><span id="croppedHash40"></span></p>
    <button id="copyButton40" disabled onclick="copyHash('croppedHash40', this.id)">Copy Text</button>

    <p><strong>Hash 30 (ed6 ku2)</strong><span id="croppedHash30"></span></p>
    <button id="copyButton30" disabled onclick="copyHash('croppedHash30', this.id)">Copy Text</button>

    p><strong>Hash 28 (312 24b[ML5GR&])</strong><span id="croppedHash28"></span></p>
    <button id="copyButton28" disabled onclick="copyHash('croppedHash28', this.id)">Copy Text</button>

    <p><strong>Hash 23 (270 ART2)</strong><span id="croppedHash23"></span></p>
    <button id="copyButton23" disabled onclick="copyHash('croppedHash23', this.id)">Copy Text</button>

    <p><strong>Hash 20:</strong><span id="croppedHash20"></span></p>
    <button id="copyButton20" disabled onclick="copyHash('croppedHash20', this.id)">Copy Text</button>

    <p><strong>Hash 18:</strong><span id="croppedHash18"></span></p>
    <button id="copyButton18" disabled onclick="copyHash('croppedHash18', this.id)">Copy Text</button>

    <p><strong>Hash 13:</strong><span id="croppedHash13"></span></p>
    <button id="copyButton13" disabled onclick="copyHash('croppedHash13', this.id)">Copy Text</button>
</body></html>
