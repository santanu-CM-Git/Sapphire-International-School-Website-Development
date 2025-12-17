        // Everychild leader carousel
        let currentCarouselSlide = 0;

        function moveCarousel(direction) {
            const slides = document.querySelector('.carousel_inner');
            const totalSlides = slides.children.length;
            currentCarouselSlide = (currentCarouselSlide + direction + totalSlides) % totalSlides;
            slides.style.transform = `translateX(-${currentCarouselSlide * 100}%)`;
        }

        function toggleOverlay(item) {
            const activeItems = document.querySelectorAll('.carousel_item.active');
            activeItems.forEach(i => i.classList.remove('active'));
            item.classList.toggle("active");
        }

        // Learning Stage carousel
        let currentSlide = 0;
        const slides = document.querySelectorAll('.carousel-stage');

        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.classList.remove('carousel-active');
                if (i === index) {
                    slide.classList.add('carousel-active');
                }
            });
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }

        function prevSlide() {
            currentSlide = (currentSlide - 1 + slides.length) % slides.length;
            showSlide(currentSlide);
        }


        setInterval(nextSlide, 5000);


        // Video Testimonials

           const testimonials = document.querySelectorAll('.testimonial');

    testimonials.forEach(testimonial => {
        const playIcon = testimonial.querySelector('.play-icon');
        const video = testimonial.querySelector('video');
        const thumbnail = testimonial.querySelector('img');

        playIcon.addEventListener('click', () => {
            thumbnail.style.display = 'none';  // Hide the thumbnail
            video.style.display = 'block';  // Show the video
            playIcon.style.display = 'none';  // Hide the play icon
            video.play();  // Automatically start the video
        });
    });


    // Instagram Feed

        const accessToken = 'IGQWRQYjQ0UGVzbnVhMUR3T0x1R19jek1uTHJnLUY5cjAwSF8zeE5Ia0tMdTY5VmZAFNnFqeVNyZA09ETU82Y1ItWk9KZAUp2NE5QUTJ4MV85c25zYUxJcTlKaVV3eFNSSlBvOERLbVlhYVZAjSGswOUNpODR4bGVKRjAZD'; // Replace with your actual access token
        let posts = []; 
        let displayedPosts = 0; 
        const postsPerLoad = 13; 
        const logoUrl = 'https://sapphireschool.in/wp-content/themes/sapphire/images/sapphire-logo-alt.png'; 

        
        fetch(`https://graph.instagram.com/me/media?fields=id,media_type,media_url,permalink,caption,username&access_token=${accessToken}`)
            .then(response => response.json())
            .then(data => {
                posts = data.data;
                displayPosts(); 
            })
            .catch(error => console.error('Error fetching Instagram data:', error));

       
        function displayPosts() {
            const feedContainer = document.getElementById('instagramFeed');
            let count = 0;

            
            posts.slice(displayedPosts, displayedPosts + postsPerLoad).forEach(post => {
                if (post.media_type === "IMAGE" || post.media_type === "CAROUSEL_ALBUM") {
                    const postElement = document.createElement('div');
                    postElement.classList.add('insta-post');

                 
                    postElement.innerHTML = `
                        <div class="insta-header">
                            <img src="${logoUrl}" alt="Sapphire International School Logo" class="profile-pic">
                            <span class="username">${post.username}</span>
                        </div>
                        <img src="${post.media_url}" alt="Post Image" class="insta-image">
                        <div class="insta-footer">
                            <div class="icon-group">
                                <i class="far fa-heart"></i>
                                <i class="far fa-comment"></i>
                                <i class="far fa-paper-plane"></i>
                            </div>
                            <i class="far fa-bookmark"></i>
                        </div>`;
                    
                    feedContainer.appendChild(postElement);
                    count++;
                }
            });

            displayedPosts += count; 

           
            if (displayedPosts >= posts.length) {
                document.getElementById('loadMoreBtn').style.display = 'none';
            }
        }

        document.getElementById('loadMoreBtn').addEventListener('click', displayPosts);