import React from 'react'
import './Gallery7.css'
import ImgAsset from '../public'
export default function Gallery7 () {
	return (
		<div className='Gallery7_Gallery7'>
			<div className='SectionTitle'>
				<span className='ImageGallery'>Image Gallery</span>
				<span className='Loremipsumdolorsitametconsecteturadipiscingelit'>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</span>
			</div>
			<div className='Content'>
				<img className='PlaceholderImage' src = {ImgAsset.Testimonial15_PlaceholderImage} />
				<div className='Content_1'>
					<img className='PlaceholderImage_1' src = {ImgAsset.Testimonial15_PlaceholderImage} />
					<img className='PlaceholderImage_2' src = {ImgAsset.Testimonial15_PlaceholderImage} />
				</div>
			</div>
		</div>
	)
}