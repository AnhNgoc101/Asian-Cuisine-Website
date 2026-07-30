<body>
	<div id='wrapper'>
		
		<div >
			<div id="bigPic">
				
				<img src="images/1.jpg" width =  "770" height = "200" alt="" />
				<img src="images/2.jpg" width =  "770" height = "200" alt="" />
				<img src="images/3.jpg" width =  "770" height = "200" alt="" />
				<img src="images/4.jpg" width =  "770" height = "200" alt="" />
				<img src="images/5.jpg" width =  "770" height = "200" alt="" />
				<img src="images/6.jpg" width =  "770" height = "200" alt="" />
				<img src="images/7.jpg" width =  "770" height = "200" alt="" />
				<img src="images/8.jpg" width =  "770" height = "200" alt="" />
				<img src="images/9.jpg" width =  "770" height = "200" alt="" />
				<img src="images/10.jpg" width =  "770" height = "200" alt="" />
			</div>
			
			
			<ul id="thumbs">
				<li class='active' rel='1'><img src="images/hq_14.jpg" alt="" /></li>
				<li rel='2'><img src="images/hq_8.jpg" alt="" /></li>
				<li rel='3'><img src="images/hq_5.jpg" alt="" /></li>
				<li rel='4'><img src="images/nb_7.jpg" alt="" /></li>
				<li rel='5'><img src="images/nb_11.jpg" alt="" /></li>
				<li rel='6'><img src="images/nb_12.jpg" alt="" /></li>
				<li rel='7'><img src="images/tq_11.jpg" alt="" /></li>
				<li rel='8'><img src="images/tq_12.jpg" alt="" /></li>
				<li rel='9'><img src="images/hq_9.jpg" alt="" /></li>
				<li rel='10'><img src="images/tq_5.jpg" alt="" /></li>
			</ul>
		
		</div>
		
	</div>
	
	</div>

	<script type="text/javascript">
	let currentImage;
let currentIndex = -1;
let myTimer;

function showImage(index) {
    const images = $('#bigPic img');
    if (index < images.length) {
        const indexImage = images.get(index);
        if (currentImage && currentImage !== indexImage) {
            $(currentImage).css('z-index', 2);
            clearTimeout(myTimer);
            $(currentImage).fadeOut(250, function () {
                $(this).css({ display: 'none', 'z-index': 1 });
                myTimer = setTimeout(showNext, 3000);
            });
        }
        $(indexImage).css({ display: 'block', opacity: 1 });
        currentImage = indexImage;
        currentIndex = index;
        $('#thumbs li').removeClass('active');
        $('#thumbs li').eq(index).addClass('active');
    }
}

function showNext() {
    const len = $('#bigPic img').length;
    const next = currentIndex < len - 1 ? currentIndex + 1 : 0;
    showImage(next);
}

$(document).ready(function () {
    showImage(0);
    myTimer = setTimeout(showNext, 3000);

    $('#thumbs li').on('click', function () {
        const index = $(this).index(); // không dùng rel nữa
        showImage(index);
    });
});

	</script>	
</body>