function checkAll(){
    let rows = document.querySelectorAll('.check')
    let all = document.getElementById('all')
    if (all.checked) {
        rows.forEach((row)=>{
            row.checked = true
        })
    }
    if (!all.checked) {
        rows.forEach((row)=>{
            row.checked = false
        })
    }
}

let rows = document.querySelectorAll('.check')
let all = document.getElementById('all')
let checkAllFlag = true
rows.forEach((row)=>{
    row.addEventListener('click', ()=>{
        if (!row.checked) {
            all.checked = false
            checkAllFlag = false
        }
        rows.forEach((item)=>{
            if (!item.checked) {
                checkAllFlag = false
            }
        })
        if (checkAllFlag) {
            all.checked = true
        }
    })
})