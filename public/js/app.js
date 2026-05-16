$(document).ready(function(){

    // Start Back to tops 

        $('.back-to-tops').hide();
        $(window).scroll(function(){

            const position = $(this).scrollTop();
            // console.log(position);

            if(position >= 415){
                $('.back-to-tops').fadeIn(1000);
            }else{
                $('.back-to-tops').fadeOut(1000);
            }

        });

    // End Back to tops 

    // Start Navbar Section 

        $(window).scroll(function(){
            // console.log('hay');

            const position = $(this).scrollTop();
            // console.log(position);

            if(position >= 100){
                $('.navbar').addClass('navmenus');
            }else{
                $('.navbar').removeClass('navmenus');
            }

        });

        $('.navbuttons').click(function(){
            $(this).toggleClass('crossxs');
        });

    // End Navbar Section

    // Start Property Section
        
        $('.propertylists').click(function(){
            // console.log('hi');

            $(this).addClass('activeitems').siblings().removeClass('activeitems');

            const filtervalue = $(this).attr('data-filter');
            // const filtervalue = $(this).data('filter');
            // console.log(filtervalue);

            if(filtervalue === 'all'){
                $('.filters').show('slide',500);
            }else{
                $('.filters').hide();

                $('.filters').not('.'+filtervalue).hide('slide',500);
                $('.filters').filter('.'+filtervalue).show('slide',500);
            }

        });

    // End Property Section 

    // Start Adv Section 
        $(window).scroll(function(){

            const position = $(this).scrollTop();
            // console.log(position);

            if(position >= 1200){
                $('.homeimgs').addClass('fromlefts');
                $('.advimgs').addClass('fromrights');
            }else{
                $('.homeimgs').removeClass('fromlefts');
                $('.advimgs').removeClass('fromrights');
            }

        });
    // End Adv Section 

    // Start Footer Section 

        const getdate = new Date();
        const getautoyear =  getdate.getFullYear();

        $('#autoyear').text(getautoyear);

        console.log(getautoyear);


    // End Footer Section 


});