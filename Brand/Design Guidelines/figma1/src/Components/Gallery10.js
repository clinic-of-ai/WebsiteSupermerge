import React from 'react'
import './Gallery10.css'
import ImgAsset from '../public'
export default function Gallery10 () {
	return (
		<div className='Gallery10_Gallery10'>
			<div className='SectionTitle'>
				<span className='ImageGallery'>Image Gallery</span>
				<span className='Loremipsumdolorsitametconsecteturadipiscingelit'>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</span>
			</div>
			<div className='Content'>
				<div className='Column'>
					<img className='PlaceholderImage' src = {ImgAsset.Gallery10_PlaceholderImage} />
					<img className='PlaceholderImage_1' src = {ImgAsset.Gallery10_PlaceholderImage} />
				</div>
				<div className='Column_1'>
					<img className='PlaceholderImage_2' src = {ImgAsset.Gallery10_PlaceholderImage} />
					<img className='PlaceholderImage_3' src = {ImgAsset.Gallery10_PlaceholderImage} />
					<img className='PlaceholderImage_4' src = {ImgAsset.Gallery10_PlaceholderImage} />
				</div>
				<div className='Column_2'>
					<img className='PlaceholderImage_5' src = {ImgAsset.Gallery10_PlaceholderImage} />
					<img className='PlaceholderImage_6' src = {ImgAsset.Gallery10_PlaceholderImage} />
				</div>
			</div>
		</div>
	)
}