// ================= CONFIG =================
const allowedExtensions = ["jpg","jpeg","png"];
const allowedMime = ["image/jpeg","image/png"];
const forbiddenWords = ["xss","injected","script","alert"];
const maxFiles = 1;
const maxSize = 5 * 1024 * 1024;

const fileInput = document.getElementById("path");
const filePreview = document.getElementById("bannerImage");
let selectedFiles = [];

// ================= HELPERS =================
function isValidFileName(fileName){
    const invalidPattern = /[\\\/:*?"<>|]/;
    return typeof fileName==="string" && fileName.trim().length>0 && !invalidPattern.test(fileName);
}

function containsForbiddenWords(fileName){
    const lower = fileName.toLowerCase();
    return forbiddenWords.some(w=>lower.includes(w));
}

function hasDoubleExtension(name){
    return name.split(".").length>2;
}

function getExtension(name){
    return name.split(".").pop().toLowerCase();
}

function fileAlreadySelected(newFile){
    return selectedFiles.some(file =>
        file.name===newFile.name &&
        file.size===newFile.size &&
        file.lastModified===newFile.lastModified
    );
}

// ================= MAGIC NUMBER VALIDATION =================
function readMagicNumber(file){
    return new Promise(resolve=>{
        const reader = new FileReader();
        reader.onload = e=>{
            const arr = new Uint8Array(e.target.result).subarray(0,8);
            let header = "";
            arr.forEach(b=>header += b.toString(16));
            resolve(header);
        };
        reader.readAsArrayBuffer(file.slice(0,8));
    });
}

function validateSignature(header, mime){
    if(mime==="application/pdf") return header.startsWith("25504446");
    if(mime==="image/jpeg") return header.startsWith("ffd8");
    if(mime==="image/png") return header.startsWith("89504e47");
    if(mime==="image/gif") return header.startsWith("47494638");
    if(mime==="image/webp") return true; // RIFF check optional
    return false;
}

// ================= PREVIEW =================
function previewFile(file){
    const previewItem = document.createElement("div");
    previewItem.className="preview-item";

    if(file.type.startsWith("image/")){
        const img=document.createElement("img");
        const url=URL.createObjectURL(file);
        img.src=url;
        img.onload=()=>URL.revokeObjectURL(url);
        previewItem.appendChild(img);
    }else{
        previewItem.innerHTML='<i class="fas fa-regular fa-file-pdf csp_css_20"></i>';
    }

    const link=document.createElement("a");
    link.href=URL.createObjectURL(file);
    link.target="_blank";
    link.className="a_doc_view_btn";
    link.innerHTML='<i class="fas fa-solid fa-eye"></i>';
    previewItem.appendChild(link);

    filePreview.appendChild(previewItem);
}

// ================= MAIN =================
fileInput.addEventListener("change", async e => {
    let errorMessage = "";

    const file = e.target.files[0];

    if (!file) return;

    selectedFiles = [];

    if (selectedFiles.length >= maxFiles) {
        errorMessage += "Max files reached<br>";
    } else if (file.size > maxSize) {
        errorMessage += `File "${file.name}" exceeds the size limit of 5MB.<br>`;
    } else if (!isValidFileName(file.name)) {
        errorMessage += `Invalid file name. Please avoid using special characters<br>`;
    } else if (containsForbiddenWords(file.name)) {
        errorMessage += `Invalid File Name!! The uploaded file contains malicious content.<br>`;
    } else if (hasDoubleExtension(file.name)) {
        errorMessage += `Double extension detected. File "${file.name}" has a double extension. This may be unsafe.<br>`;
    } else {
        const ext = getExtension(file.name);
        if (!allowedExtensions.includes(ext)) {
            errorMessage += `Invalid extension "${file.name}"<br>`;
        } else if (!allowedMime.includes(file.type)) {
            errorMessage += `Invalid MIME "${file.name}"<br>`;
        } else if (fileAlreadySelected(file)) {
            errorMessage += `File "${file.name}" is already selected.<br>`;
        } else {
            const header = await readMagicNumber(file);
            if (!validateSignature(header, file.type)) {
                errorMessage += `Signature mismatch "${file.name}"<br>`;
            } else {
                if ( errorMessage === "" ) {
                    selectedFiles.push(file);
                    previewFile(file);
                }
            }
        }
    }

    $("#ifHasAttachment").val(selectedFiles.length);
    $("#errorMessage").html(errorMessage);
});
