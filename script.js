const API_URL="api/students.php",DELETE_URL="api/student_delete.php";
const tableBody=document.getElementById("studentTableBody"),searchInput=document.getElementById("searchInput"),notice=document.getElementById("notice");
let searchTimer;
function showNotice(message,type="success"){notice.textContent=message;notice.className=`notice show ${type}`;clearTimeout(showNotice.timer);showNotice.timer=setTimeout(()=>notice.className="notice",5000)}
function esc(v){return String(v??"").replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#039;"}[c]))}
function fmt(v){if(!v)return "—";const d=new Date(`${v}T00:00:00`);return Number.isNaN(d.getTime())?esc(v):d.toLocaleDateString(undefined,{day:"2-digit",month:"short",year:"numeric"})}
async function loadStudents(q=""){
 tableBody.innerHTML='<tr><td colspan="5" class="empty-state">Loading student records...</td></tr>';
 try{const r=await fetch(`${API_URL}?search=${encodeURIComponent(q)}`);const data=await r.json();if(!r.ok||!data.success)throw new Error(data.message||"Unable to load records.");
 if(!data.data.length){tableBody.innerHTML='<tr><td colspan="5" class="empty-state">No student records found.</td></tr>'}
 else{tableBody.innerHTML=data.data.map(s=>`<tr><td><strong>${esc(s.full_name)}</strong><small>${esc(s.email)}</small></td><td>${esc(s.course)}</td><td>${esc(s.phone)}</td><td>${fmt(s.created_date)}</td><td><button class="delete-button" data-delete-id="${Number(s.id)}" type="button">Delete</button></td></tr>`).join("")}
 document.getElementById("recordCount").textContent=`${data.data.length} record${data.data.length===1?"":"s"} shown`;
 }catch(e){tableBody.innerHTML='<tr><td colspan="5" class="empty-state">Could not connect to the application API. Run through PHP/Apache and configure the MySQL database.</td></tr>';document.getElementById("recordCount").textContent="Connection unavailable";showNotice(e.message,"error")}
}
tableBody.addEventListener("click",async e=>{const b=e.target.closest("[data-delete-id]");if(!b)return;const id=Number(b.dataset.deleteId);if(!id||!confirm("Delete this student record?"))return;b.disabled=true;try{const r=await fetch(DELETE_URL,{method:"POST",headers:{"Content-Type":"application/json"},body:JSON.stringify({id})});const d=await r.json();if(!r.ok||!d.success)throw new Error(d.message||"Delete failed.");showNotice("Student record deleted.");loadStudents(searchInput.value.trim())}catch(err){b.disabled=false;showNotice(err.message,"error")}});
searchInput.addEventListener("input",()=>{clearTimeout(searchTimer);searchTimer=setTimeout(()=>loadStudents(searchInput.value.trim()),300)});
document.getElementById("refreshButton").addEventListener("click",()=>loadStudents(searchInput.value.trim()));
loadStudents();
