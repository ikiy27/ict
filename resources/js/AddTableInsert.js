var index = 1;
function addRow(tableID) {

							// limit the user from creating fields more than your limits
				var qtt=document.getElementById("quantiti").value;		
                var table=document.getElementById("dataTable");
				var rowCount = table.rows.length;
				rowCount--;
				if(rowCount < 5000){
					document.getElementById("quantiti").value= rowCount+1;
					var row=table.insertRow(table.rows.length);
					var cell0 = row.insertCell(0);
					var t0=document.createElement("input");
					var num= rowCount + 1;
						t0.type = "checkbox";
						t0.id = "chk";
						t0.name = "chk["+num+"]";
						cell0.appendChild(t0);
					var cell1=row.insertCell(1);
					var t1=document.createElement("input");                    
						t1.id = "NSiri"+index;
						t1.type = "text";
						t1.name = "NSiri[]";
						cell1.appendChild(t1);
						document.getElementById(t1.id).className = "form-control input-lg";
						qtt = num;
						document.getElementById(t1.id).readOnly = false;
					var t3=document.createElement("input");                    
						t3.id = "tagsiriID"+index;
						t3.type = "hidden";
						t3.name = "tagsiriID[]";
						cell1.appendChild(t3);
						document.getElementById(t3.id).readOnly = true;
					var cell2=row.insertCell(2);
					var t2=document.createElement("input");
						t2.id = "NTag"+num;
						t2.type = "text";
						t2.name = "NTag[]";
						cell2.appendChild(t2);
						document.getElementById(t2.id).readOnly = false;
						document.getElementById(t2.id).className = "form-control input-lg";
				}else{
					alert("Jumlah maximum pemesanan minuman adalah 1000.");
			   
	}
	index++;
}

function deleteRow(tableID) {
	var table = document.getElementById(tableID);
	var rowCount = table.rows.length;
	for(var i=0; i<rowCount; i++) {
		var row = table.rows[i];
		var chkbox = row.cells[0].childNodes[0];
		if(null != chkbox && true == chkbox.checked) {
			table.deleteRow(i);
			rowCount--;
			document.getElementById("quantiti").value= rowCount-1;
			i--;
		}
	}
}