import React from 'react'
import './Gallery3.css'
import ImgAsset from '../public'
export default function Gallery3 () {
	return (
		<div className='Gallery3_Gallery3'>
			<div className='SectionTitle'>
				<span className='ImageGallery'>Image Gallery</span>
				<span className='Loremipsumdolorsitametconsecteturadipiscingelit'>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</span>
			</div>
			<div className='Content'>
				<img className='PlaceholderImage' src = {ImgAsset.Gallery10_PlaceholderImage} />
				<img className='PlaceholderImage_1' src = {ImgAsset.Gallery10_PlaceholderImage} />
				<img className='PlaceholderImage_2' src = {ImgAsset.Gallery10_PlaceholderImage} />
			</div>
		</div>
	)
}