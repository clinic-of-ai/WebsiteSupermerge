import React from 'react'
import './Gallery21.css'
import ImgAsset from '../public'
export default function Gallery21 () {
	return (
		<div className='Gallery21_Gallery21'>
			<div className='SectionTitle'>
				<span className='ImageGallery'>Image Gallery</span>
				<span className='Loremipsumdolorsitametconsecteturadipiscingelit'>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</span>
			</div>
			<div className='Content'>
				<div className='Content_1'>
					<img className='PlaceholderImage' src = {ImgAsset.Testimonial15_PlaceholderImage} />
					<img className='PlaceholderImage_1' src = {ImgAsset.Testimonial15_PlaceholderImage} />
					<img className='PlaceholderImage_2' src = {ImgAsset.Testimonial15_PlaceholderImage} />
				</div>
				<div className='Content_2'>
					<div className='SliderDots'>
						<div className='Dot'/>
						<div className='Dot_1'/>
						<div className='Dot_2'/>
						<div className='Dot_3'/>
					</div>
					<div className='SliderButtons'>
					</div>
				</div>
			</div>
		</div>
	)
}