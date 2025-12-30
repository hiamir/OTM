var beforeload = (new Date()).getTime();


const queryString = window.location.search;
const urlParams = new URLSearchParams(queryString);
const topic = urlParams.get('topic');
const pdflink = urlParams.get('pdflink');
if (topic === "corona") {
	document.getElementById("topic").innerHTML = "Topic - Coronavirus (COVID-19)";
} else if (topic === "breast_cancer") {
	document.getElementById("topic").innerHTML = "Topic - Breast Cancer";
} else if (topic === "diabetes") {
	document.getElementById("topic").innerHTML = "Topic - Diabetes";
} else if (topic === "hiv") {
	document.getElementById("topic").innerHTML = "Topic - HIV/AIDS";
} else if (topic === "respiratory_infections") {
	document.getElementById("topic").innerHTML = "Topic - Respiratory Infections";
} else if (topic === "hypertension") {
	document.getElementById("topic").innerHTML = "Topic - Hypertension";
}


$(".count").each(countUp);

function countUp() {
	var num = $(this).text();
	var decimal = 0;
	if (num.indexOf(".") > 0) { // if number is Decimal
		decimal = num.toString().split(".")[1].length;
	}
	var result = /^\d+(\.\d+)?%$/.test(num);
	if (result == true) {
		console.log("The percent is=" + num);
		console.log(num.toString().split("%")[0])
	}

	$(this)
		.prop("Counter", 0.0)
		.animate({
			Counter: $(this).text()
		}, {
			duration: 2000,
			easing: "swing",
			step: function (now) {
				if (num.indexOf(".") > 0) {
					$(this).text(parseFloat(now).toFixed(decimal));
				} else {
					$(this).text(Math.ceil(now).toString().replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1,"));
				}

			}
		});
}

function getPageLoadTime() {
	//calculate the current time in afterload
	//   var afterload = (new Date()).getTime();
	// now use the beforeload and afterload to calculate the seconds
	//   seconds = (afterload - beforeload) / 1000;
	// Place the seconds in the innerHTML to show the results
	//   return seconds;
	//   $("body").text('Loaded in  ' + seconds + ' sec(s).');
    const headerHeight = ($('header').height());
	const windowHeight = $(window).height();
	$('.loader-main').height(windowHeight - headerHeight + 'px')

	var state = document.readyState;
	if (state == "interactive") {
		document.getElementById("content").style.visibility = "hidden";
	} else if (state == "complete") {
		setTimeout(function () {
			document.getElementById("interactive");
			document.getElementById("loader-main").style.visibility = "hidden";
			document.getElementById("content").style.visibility = "visible";
		}, 500);
	}

}

$(window).on('load', function () {

	(getPageLoadTime())
});

