import React from 'react'
import './thumb.css'
import ImgAsset from '../public'
export default function Thumb () {
	return (
		<div className='thumb_thumb'>
			<div className='Rectangle131'/>
			<div className='Group'>
				<img className='Vector' src = {ImgAsset.thumb_Vector} />
				<img className='Vector_1' src = {ImgAsset.thumb_Vector_1} />
				<img className='Vector_2' src = {ImgAsset.thumb_Vector_2} />
			</div>
			<div className='Rectangle132'/>
			<div className='Group4109'>
				<div className='Group4107'>
					<img className='Path60119' src = {ImgAsset.thumb_Path60119} />
				</div>
				<div className='Group4108'>
					<img className='DarwinData' src = {ImgAsset.thumb_DarwinData} />
					<img className='DarwinData_1' src = {ImgAsset.thumb_DarwinData_1} />
				</div>
			</div>
			<span className='Resultsthatwillmakeyouwonderwhyyoudidntfindussooner'>Results that will make you wonder why you didn't find us sooner.</span>
			<span className='Weguideyouthroughtheprocessbycreatingcustomcosteffectivesolutionsthatdeliverrealbusinessvalue'>We guide you through the process by creating custom, cost-effective solutions that deliver real business value. </span>
			<img className='PlaceholderImage' src = {ImgAsset.thumb_PlaceholderImage} />
		</div>
	)
}