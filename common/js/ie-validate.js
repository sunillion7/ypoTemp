/* Function to check browser less than IE 9 */
var location_path = "/browser-upgrade/";
var ie = document.documentMode;
if(ie != undefined && ie < 9){
	if(window.location.pathname != location_path){
		window.location.href = location_path;
	}
}