function get_image(){

    let image_field=$('.wd_image_button');
    
    var frame=wp.media({
        title:"Select or Upload Image",
        button:{
            text:"Use this image"
        },
        multiple:false
    });

    frame.on('select', function(){
        var attachment=frame.state().get('selection').first().toJSON();
        image_field.closest('.image-div').find('.wd_image_field').val(attachment.url);
    });
    frame.open();
}
